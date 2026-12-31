<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

namespace NukeViet\Module\shop\Shared;

use RuntimeException;
use ZipArchive;

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

/**
 * Tạo tệp Excel (.xlsx) đơn giản, không cần thư viện ngoài (chỉ cần ZipArchive của PHP).
 * Dòng được ghi thẳng ra tệp tạm nên xuất được nhiều đơn mà không tốn bộ nhớ.
 * Máy chủ không có ZipArchive thì xuất CSV UTF-8 có BOM (Excel mở được) với trang tính đầu tiên.
 *
 * Kiểu cột: 'text' (chữ), 'int' (số), 'money' (số có dấu phân cách hàng nghìn)
 */
class Xlsx
{
    private array $sheets = [];
    private int $current = -1;
    private string $dir;
    private bool $csv;

    public function __construct()
    {
        $this->csv = !class_exists(ZipArchive::class);
        $dir = defined('NV_TEMP_DIR') ? NV_ROOTDIR . '/' . NV_TEMP_DIR : '';
        $this->dir = ($dir !== '' and is_dir($dir) and is_writable($dir)) ? $dir : sys_get_temp_dir();
    }

    public function isCsv(): bool
    {
        return $this->csv;
    }

    /**
     * Thêm trang tính và dòng tiêu đề
     *
     * @param array $columns Mỗi cột: [tiêu đề, kiểu, độ rộng]
     */
    public function addSheet(string $name, array $columns): void
    {
        if ($this->csv and !empty($this->sheets)) {
            // CSV chỉ có một trang: bỏ qua các trang sau
            $this->sheets[] = ['skip' => true];
            $this->current = array_key_last($this->sheets);

            return;
        }
        $file = tempnam($this->dir, 'vsx');
        if ($file === false) {
            throw new RuntimeException('Cannot create temp file');
        }
        $fp = fopen($file, 'wb');
        $types = array_map(fn ($c) => $c[1] ?? 'text', $columns);
        $name = trim(preg_replace('/[\[\]\:\*\?\/\\\\]/', ' ', $name));
        $name = mb_substr($name !== '' ? $name : 'Sheet' . (count($this->sheets) + 1), 0, 31);
        $this->sheets[] = ['name' => $name, 'file' => $file, 'fp' => $fp, 'types' => $types, 'rows' => 0, 'cols' => count($columns), 'skip' => false];
        $this->current = array_key_last($this->sheets);
        if ($this->csv) {
            fwrite($fp, "\xEF\xBB\xBF");
        } else {
            $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
                . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
                . '<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews><cols>';
            foreach ($columns as $i => $c) {
                $xml .= '<col min="' . ($i + 1) . '" max="' . ($i + 1) . '" width="' . (float) ($c[2] ?? 14) . '" customWidth="1"/>';
            }
            fwrite($fp, $xml . '</cols><sheetData>');
        }
        $this->addRow(array_map(fn ($c) => (string) $c[0], $columns), 'head');
    }

    /**
     * Chọn trang tính để ghi tiếp (số thứ tự từ 0 theo thứ tự addSheet)
     */
    public function select(int $index): void
    {
        isset($this->sheets[$index]) && $this->current = $index;
    }

    /**
     * Thêm một dòng vào trang tính đang ghi
     *
     * @param string $style '' thường, 'head' tiêu đề, 'bold' dòng tổng
     */
    public function addRow(array $values, string $style = ''): void
    {
        if (!isset($this->sheets[$this->current])) {
            return;
        }
        $sheet = &$this->sheets[$this->current];
        if ($sheet['skip']) {
            return;
        }
        $values = array_values($values);
        ++$sheet['rows'];
        if ($this->csv) {
            $out = [];
            foreach ($values as $v) {
                $v = (string) $v;
                // Chặn công thức khi mở bằng Excel
                preg_match('/^[=+\-@\t\r]/', $v) && !is_numeric($v) && $v = "'" . $v;
                $out[] = $v;
            }
            fputcsv($sheet['fp'], $out, ',', '"', '');

            return;
        }
        $r = $sheet['rows'];
        $xml = '<row r="' . $r . '">';
        foreach ($values as $i => $v) {
            $ref = self::col($i) . $r;
            $type = $style === 'head' ? 'text' : ($sheet['types'][$i] ?? 'text');
            $s = match (true) {
                $style === 'head' => 1,
                $type === 'money' => $style === 'bold' ? 3 : 2,
                $style === 'bold' => 4,
                default => 0
            };
            if ($v === null or $v === '') {
                $xml .= $s ? '<c r="' . $ref . '" s="' . $s . '"/>' : '';
            } elseif ($type !== 'text' and is_numeric($v)) {
                $xml .= '<c r="' . $ref . '"' . ($s ? ' s="' . $s . '"' : '') . '><v>' . (0 + $v) . '</v></c>';
            } else {
                $xml .= '<c r="' . $ref . '" t="inlineStr"' . ($s ? ' s="' . $s . '"' : '') . '><is><t xml:space="preserve">' . self::esc((string) $v) . '</t></is></c>';
            }
        }
        fwrite($sheet['fp'], $xml . '</row>');
    }

    /**
     * Gửi tệp cho trình duyệt tải về rồi dừng
     *
     * @param string $name Tên tệp không có phần mở rộng
     */
    public function download(string $name): void
    {
        $file = $this->build();
        $name .= $this->csv ? '.csv' : '.xlsx';
        while (ob_get_level()) {
            ob_end_clean();
        }
        header('Content-Type: ' . ($this->csv ? 'text/csv; charset=utf-8' : 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'));
        header('Content-Disposition: attachment; filename="' . preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $name) . '"; filename*=UTF-8\'\'' . rawurlencode($name));
        header('Content-Length: ' . filesize($file));
        header('Cache-Control: private, no-store, max-age=0');
        header('X-Content-Type-Options: nosniff');
        readfile($file);
        @unlink($file);
        exit();
    }

    /**
     * Đóng các trang tính và đóng gói. Trả về đường dẫn tệp tạm (người gọi tự xóa)
     */
    public function build(): string
    {
        $sheets = array_values(array_filter($this->sheets, fn ($s) => !$s['skip']));
        if (empty($sheets)) {
            throw new RuntimeException('No sheet');
        }
        if ($this->csv) {
            fclose($sheets[0]['fp']);

            return $sheets[0]['file'];
        }
        $zipFile = tempnam($this->dir, 'vsz');
        $zip = new ZipArchive();
        if ($zipFile === false or $zip->open($zipFile, ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Cannot create xlsx');
        }
        $wbSheets = '';
        $wbRels = '';
        $ctSheets = '';
        foreach ($sheets as $i => $s) {
            fwrite($s['fp'], '</sheetData></worksheet>');
            fclose($s['fp']);
            $n = $i + 1;
            $zip->addFile($s['file'], 'xl/worksheets/sheet' . $n . '.xml');
            $wbSheets .= '<sheet name="' . self::esc($s['name']) . '" sheetId="' . $n . '" r:id="rId' . $n . '"/>';
            $wbRels .= '<Relationship Id="rId' . $n . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $n . '.xml"/>';
            $ctSheets .= '<Override PartName="/xl/worksheets/sheet' . $n . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        }
        $head = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
        $styles = count($sheets) + 1;
        $zip->addFromString('[Content_Types].xml', $head . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>' . $ctSheets . '</Types>');
        $zip->addFromString('_rels/.rels', $head . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', $head . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>' . $wbSheets . '</sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', $head . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' . $wbRels
            . '<Relationship Id="rId' . $styles . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>');
        // Kiểu ô: 0 thường, 1 tiêu đề (đậm, nền xám), 2 tiền, 3 tiền đậm, 4 chữ đậm
        $zip->addFromString('xl/styles.xml', $head . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<numFmts count="1"><numFmt numFmtId="164" formatCode="#,##0"/></numFmts>'
            . '<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font></fonts>'
            . '<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FFE5E7EB"/><bgColor indexed="64"/></patternFill></fill></fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="5"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            . '<xf numFmtId="164" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/>'
            . '<xf numFmtId="164" fontId="1" fillId="0" borderId="0" xfId="0" applyNumberFormat="1" applyFont="1"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/></cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>');
        $zip->close();
        foreach ($sheets as $s) {
            @unlink($s['file']);
        }

        return $zipFile;
    }

    /**
     * Tên cột Excel từ số thứ tự (0 => A, 26 => AA)
     */
    public static function col(int $i): string
    {
        $s = '';
        for ($i++; $i > 0; $i = intdiv($i - 1, 26)) {
            $s = chr(65 + ($i - 1) % 26) . $s;
        }

        return $s;
    }

    private static function esc(string $s): string
    {
        $s = preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', '', $s) ?? '';

        return htmlspecialchars($s, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}
