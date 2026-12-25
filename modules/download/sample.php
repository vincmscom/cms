<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

/**
 * Tạo file mẫu mở được, trả về [đuôi file, nội dung]
 */
function nv_download_sample_file($type, $title)
{
    $text = 'Day la file du lieu mau cua module Download. ' . change_alias($title);

    if (($type == 'docx' or $type == 'xlsx' or $type == 'zip') and class_exists('ZipArchive')) {
        $head = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $rel = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
        $ct = 'application/vnd.openxmlformats-officedocument.';
        $types = function ($parts) use ($head) {
            $xml = $head . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/>';
            foreach ($parts as $part => $mime) {
                $xml .= '<Override PartName="' . $part . '" ContentType="' . $mime . '"/>';
            }

            return $xml . '</Types>';
        };
        $rels = function ($kind, $target) use ($head, $rel) {
            return $head . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="' . $rel . '/' . $kind . '" Target="' . $target . '"/></Relationships>';
        };

        if ($type == 'docx') {
            $entries = [
                '[Content_Types].xml' => $types(['/word/document.xml' => $ct . 'wordprocessingml.document.main+xml']),
                '_rels/.rels' => $rels('officeDocument', 'word/document.xml'),
                'word/document.xml' => $head . '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body><w:p><w:r><w:t>' . $text . '</w:t></w:r></w:p></w:body></w:document>'
            ];
        } elseif ($type == 'xlsx') {
            $main = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
            $entries = [
                '[Content_Types].xml' => $types(['/xl/workbook.xml' => $ct . 'spreadsheetml.sheet.main+xml', '/xl/worksheets/sheet1.xml' => $ct . 'spreadsheetml.worksheet+xml']),
                '_rels/.rels' => $rels('officeDocument', 'xl/workbook.xml'),
                'xl/workbook.xml' => $head . '<workbook xmlns="' . $main . '" xmlns:r="' . $rel . '"><sheets><sheet name="Sheet1" sheetId="1" r:id="rId1"/></sheets></workbook>',
                'xl/_rels/workbook.xml.rels' => $rels('worksheet', 'worksheets/sheet1.xml'),
                'xl/worksheets/sheet1.xml' => $head . '<worksheet xmlns="' . $main . '"><sheetData><row r="1"><c r="A1" t="inlineStr"><is><t>' . $text . '</t></is></c></row></sheetData></worksheet>'
            ];
        } else {
            $entries = ['doc-truoc.txt' => $text];
        }

        $tmp = NV_ROOTDIR . '/' . NV_TEMP_DIR . '/' . NV_TEMPNAM_PREFIX . 'dls_' . bin2hex(random_bytes(8));
        $zip = new ZipArchive();
        if ($zip->open($tmp, ZipArchive::CREATE) === true) {
            foreach ($entries as $name => $content) {
                $zip->addFromString($name, $content);
            }
            $zip->close();
            $data = (string) file_get_contents($tmp);
            @unlink($tmp);
            if ($data !== '') {
                return [$type, $data];
            }
        }
    }

    // File PDF một trang
    $stream = 'BT /F1 12 Tf 40 780 Td (' . preg_replace('/[^A-Za-z0-9 .,\-]/', '', $text) . ') Tj ET';
    $objects = [
        '<< /Type /Catalog /Pages 2 0 R >>',
        '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
        '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
        '<< /Length ' . strlen($stream) . " >>\nstream\n" . $stream . "\nendstream",
        '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>'
    ];
    $pdf = "%PDF-1.4\n";
    $offsets = [];
    foreach ($objects as $i => $object) {
        $offsets[] = strlen($pdf);
        $pdf .= ($i + 1) . " 0 obj\n" . $object . "\nendobj\n";
    }
    $xref = strlen($pdf);
    $pdf .= "xref\n0 6\n0000000000 65535 f \n";
    foreach ($offsets as $offset) {
        $pdf .= sprintf('%010d', $offset) . " 00000 n \n";
    }
    $pdf .= "trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n" . $xref . "\n%%EOF\n";

    return ['pdf', $pdf];
}

/**
 * Ghi lại (hoặc xoá) danh sách ID dữ liệu mẫu
 */
function nv_download_sample_save($lang, $module_name, array $sample)
{
    global $db, $nv_Cache;

    $sth = $db->prepare('REPLACE INTO ' . NV_CONFIG_GLOBALTABLE . " (lang, module, config_name, config_value) VALUES (:lang, :module, 'sample', :value)");
    $sth->execute([':lang' => $lang, ':module' => $module_name, ':value' => empty($sample) ? '' : json_encode($sample)]);
    $nv_Cache->delMod('settings');
    $nv_Cache->delMod($module_name);
}

/**
 * Thêm dữ liệu mẫu, không đụng tới dữ liệu đang có
 */
function nv_download_add_sample($lang, $module_name, $module_data, $module_upload, $admin_id)
{
    global $db, $db_config;

    $prefix = $db_config['prefix'] . '_' . $lang . '_' . $module_data;
    $alias = function ($table, $title) use ($db) {
        $base = strtolower(change_alias($title));
        $try = $base;
        $sth = $db->prepare('SELECT COUNT(*) FROM ' . $table . ' WHERE alias = ?');
        for ($i = 2; ; ++$i) {
            $sth->execute([$try]);
            if (!$sth->fetchColumn()) {
                return $try;
            }
            $try = $base . '-' . $i;
        }
    };

    // Khoá => [chuyên mục cha, tên, biểu tượng, mô tả]
    $cats = [
        'bm' => ['', 'Biểu mẫu hành chính', 'file-signature', 'Mẫu đơn, tờ trình, báo cáo dùng trong công việc hằng ngày.'],
        'pm' => ['', 'Phần mềm & Công cụ', 'gear', 'Bộ cài đặt và tiện ích hỗ trợ làm việc.'],
        'hd' => ['', 'Tài liệu hướng dẫn', 'book', 'Sổ tay và hướng dẫn sử dụng.'],
        'ns' => ['bm', 'Biểu mẫu nhân sự', '', 'Đơn từ, hồ sơ dành cho nhân sự.'],
        'nb' => ['bm', 'Văn bản nội bộ', '', 'Quy trình, quy định trong đơn vị.']
    ];
    // [chuyên mục, loại file, tên, giới thiệu, phiên bản, lượt tải, lượt xem, nhóm]
    $items = [
        ['ns', 'docx', 'Mẫu đơn đăng ký và tờ trình phê duyệt kinh phí', 'Mẫu đơn kèm tờ trình, điền thông tin rồi in.', '2.0', 245, 610, [1]],
        ['bm', 'xlsx', 'Bảng tổng hợp tiến độ và dự toán ngân sách quý', 'Bảng tính theo dõi tiến độ và dự toán theo quý.', '2.1', 182, 430, [2]],
        ['nb', 'pdf', 'Quy trình vận hành và phân cấp phê duyệt nội bộ', 'Các bước xử lý và thẩm quyền phê duyệt.', '1.2', 311, 702, []],
        ['pm', 'zip', 'Bộ cài đặt phần mềm quản lý công việc', 'Gói cài đặt minh hoạ cho chuyên mục phần mềm.', '2.5.1', 874, 1930, [1]],
        ['pm', 'zip', 'Tiện ích đồng bộ máy chấm công', 'Tiện ích minh hoạ, dùng để xem cách hiển thị.', '1.4', 412, 980, []],
        ['hd', 'pdf', 'Sổ tay hướng dẫn dành cho quản trị viên', 'Hướng dẫn các thao tác quản trị thường dùng.', '3.0', 561, 1204, [1, 2]],
        ['hd', 'pdf', 'Hướng dẫn bắt đầu cho người dùng mới', 'Những việc cần làm trong ngày đầu sử dụng.', '1.0', 345, 815, [2]],
        ['ns', 'docx', 'Mẫu đơn xin nghỉ phép', 'Đơn nghỉ phép dùng cho cán bộ, nhân viên.', '1.1', 128, 296, []]
    ];

    $done = ['cats' => [], 'rows' => [], 'groups' => []];
    $weight = (int) $db->query('SELECT MAX(weight) FROM ' . $prefix . '_cat')->fetchColumn();
    $sth = $db->prepare('INSERT INTO ' . $prefix . '_cat (parentid, title, alias, icon, description, weight) VALUES (?, ?, ?, ?, ?, ?)');
    $catids = [];
    foreach ($cats as $key => $cat) {
        $sth->execute([$cat[0] === '' ? 0 : $catids[$cat[0]], nv_htmlspecialchars($cat[1]), $alias($prefix . '_cat', $cat[1]), $cat[2], $cat[3], ++$weight]);
        $done['cats'][] = $catids[$key] = (int) $db->lastInsertId();
    }

    $weight = (int) $db->query('SELECT MAX(weight) FROM ' . $prefix . '_groups')->fetchColumn();
    $sth = $db->prepare('INSERT INTO ' . $prefix . '_groups (title, alias, description, weight) VALUES (?, ?, ?, ?)');
    $gids = [];
    foreach ([1 => 'Tài liệu nổi bật', 2 => 'Nên đọc'] as $key => $title) {
        $sth->execute([$title, $alias($prefix . '_groups', $title), '', ++$weight]);
        $done['groups'][] = $gids[$key] = (int) $db->lastInsertId();
    }

    $dir = nv_download_file_dir($module_upload);
    $row = $db->prepare('INSERT INTO ' . $prefix . '_rows (catid, admin_id, title, alias, hometext, keywords, version, author, language, changelog, status, addtime, edittime, hitsview, hitsdown) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?, ?, ?, ?)');
    foreach ($items as $i => $item) {
        [$cat, $type, $title, $intro, $version, $down, $view, $groups] = $item;
        $time = NV_CURRENTTIME - $i * 3 * 86400;
        $row->execute([$catids[$cat], $admin_id, nv_htmlspecialchars($title), $alias($prefix . '_rows', $title), $intro, 'Dữ liệu mẫu', $version, 'Ban biên tập', 'Tiếng Việt', 'v' . $version . ' (' . date('d/m/Y', $time) . '): bản mẫu đầu tiên', $time, $time, $view, $down]);
        $done['rows'][] = $id = (int) $db->lastInsertId();

        $db->prepare('INSERT INTO ' . $prefix . '_content (id, bodyhtml) VALUES (?, ?)')->execute([$id, '<p>' . $intro . '</p><p>Đây là <strong>dữ liệu mẫu</strong> để xem giao diện. Anh chị có thể sửa hoặc xoá.</p>']);
        foreach ($groups as $g) {
            $db->query('INSERT INTO ' . $prefix . '_group_rows (gid, id) VALUES (' . $gids[$g] . ', ' . $id . ')');
        }

        [$ext, $data] = nv_download_sample_file($type, $title);
        $name = bin2hex(random_bytes(16)) . '.dat';
        if (file_put_contents($dir . '/' . $name, $data) !== false) {
            $db->prepare('INSERT INTO ' . $prefix . '_files (id, admin_id, title, path, size, ext, weight, addtime) VALUES (?, ?, ?, ?, ?, ?, 1, ?)')->execute([$id, $admin_id, strtolower(change_alias($title)) . '.' . $ext, $name, strlen($data), $ext, $time]);
        }
    }

    nv_download_sample_save($lang, $module_name, $done);
}
