<?php

/**
 * VinCMS - Lớp gọi dịch vụ AI để dịch nội dung
 * Dựa trên NukeViet 5, giấy phép GNU/GPL version 2 or any later version
 */

namespace NukeViet\I18n;

use RuntimeException;

/**
 * Dịch một nhóm trường (tiêu đề, mô tả, nội dung HTML...) sang ngôn ngữ khác bằng AI.
 * Gọi thẳng HTTP bằng curl để không phải kèm thêm thư viện. Hỗ trợ 3 kiểu dịch vụ:
 *  - anthropic: Claude (https://api.anthropic.com)
 *  - openai:    mọi dịch vụ theo chuẩn OpenAI Chat Completions (OpenAI, DeepSeek, OpenRouter, Groq, máy chủ riêng...)
 *  - gemini:    Google Gemini
 */
class Translator
{
    public const PROVIDERS = ['anthropic', 'openai', 'gemini'];

    /** Mỗi lần gọi AI gửi tối đa chừng này ký tự */
    public const MAX_CHARS = 8000;

    private array $config;

    /** Số ký tự nguồn đã gửi đi, dùng để thống kê chi phí */
    public int $charsSent = 0;

    /** Số lần gọi API */
    public int $requests = 0;

    /**
     * @param array $config provider, api_key, api_url, model, effort, glossary, tone, timeout
     */
    public function __construct(array $config)
    {
        $this->config = $config + [
            'provider' => 'anthropic',
            'api_key' => '',
            'api_url' => '',
            'model' => '',
            'effort' => 'low',
            'glossary' => '',
            'tone' => '',
            'timeout' => 120
        ];
        if (!in_array($this->config['provider'], self::PROVIDERS, true)) {
            throw new RuntimeException('Unknown provider: ' . $this->config['provider']);
        }
        if ($this->config['model'] === '' and $this->config['provider'] === 'anthropic') {
            $this->config['model'] = 'claude-opus-5-6';
        }
        if ($this->config['model'] === '') {
            throw new RuntimeException('Model is empty');
        }
        if ($this->config['api_key'] === '' and $this->config['api_url'] === '') {
            throw new RuntimeException('API key is empty');
        }
    }

    /**
     * Dịch các trường
     *
     * @param array  $fields   key => ['text' => string, 'type' => 'text'|'html']
     * @param string $fromName Tên ngôn ngữ nguồn, vd "Vietnamese (vi)"
     * @param string $toName   Tên ngôn ngữ đích, vd "English (en)"
     * @return array key => bản dịch
     */
    public function translate(array $fields, string $fromName, string $toName): array
    {
        // Tách trường dài thành nhiều mảnh, gom các mảnh thành từng lô vừa giới hạn
        $pieces = [];
        foreach ($fields as $key => $field) {
            $text = (string) $field['text'];
            if (trim($text) === '') {
                continue;
            }
            $isHtml = ($field['type'] ?? 'text') === 'html';
            foreach (self::split($text, $isHtml) as $i => $chunk) {
                $pieces[] = ['key' => $key, 'part' => $i, 'text' => $chunk, 'html' => $isHtml];
            }
        }

        $batches = [];
        $batch = [];
        $size = 0;
        foreach ($pieces as $piece) {
            $len = mb_strlen($piece['text']);
            if (!empty($batch) and $size + $len > self::MAX_CHARS) {
                $batches[] = $batch;
                $batch = [];
                $size = 0;
            }
            $batch[] = $piece;
            $size += $len;
        }
        !empty($batch) && $batches[] = $batch;

        $parts = [];
        foreach ($batches as $batch) {
            $payload = [];
            $htmlKeys = [];
            foreach ($batch as $n => $piece) {
                $k = 'f' . $n;
                $payload[$k] = $piece['text'];
                $piece['html'] && $htmlKeys[] = $k;
            }
            $result = $this->request($payload, $htmlKeys, $fromName, $toName);
            foreach ($batch as $n => $piece) {
                $parts[$piece['key']][$piece['part']] = $result['f' . $n];
            }
        }

        $out = [];
        foreach ($fields as $key => $field) {
            if (!isset($parts[$key])) {
                $out[$key] = (string) $field['text'];
                continue;
            }
            ksort($parts[$key]);
            $out[$key] = implode('', $parts[$key]);
        }

        return $out;
    }

    /**
     * Cắt văn bản dài theo ranh giới đoạn văn, không cắt giữa thẻ HTML
     */
    public static function split(string $text, bool $html): array
    {
        if (mb_strlen($text) <= self::MAX_CHARS) {
            return [$text];
        }
        $pattern = $html ? '#(?<=</p>|</div>|</li>|</ul>|</ol>|</table>|</h[1-6]>|<br>|<br/>|<br />|</blockquote>)#i' : '/(?<=\n)/';
        $blocks = preg_split($pattern, $text) ?: [$text];
        $chunks = [];
        $cur = '';
        foreach ($blocks as $block) {
            if ($cur !== '' and mb_strlen($cur) + mb_strlen($block) > self::MAX_CHARS) {
                $chunks[] = $cur;
                $cur = '';
            }
            $cur .= $block;
            // Một đoạn đơn lẻ vẫn quá dài thì cắt cứng theo câu
            while (mb_strlen($cur) > self::MAX_CHARS * 1.5) {
                $cut = mb_strrpos(mb_substr($cur, 0, self::MAX_CHARS), '. ');
                $cut = ($cut === false) ? self::MAX_CHARS : $cut + 2;
                $chunks[] = mb_substr($cur, 0, $cut);
                $cur = mb_substr($cur, $cut);
            }
        }
        $cur !== '' && $chunks[] = $cur;

        return $chunks;
    }

    public function systemPrompt(string $fromName, string $toName): string
    {
        $prompt = "You translate website content from {$fromName} to {$toName}.\n"
            . "You receive a JSON object. Return only a JSON object with exactly the same keys, each value translated.\n"
            . "Rules:\n"
            . "- Keep HTML tags, attributes, URLs, e-mail addresses, numbers, prices, dates and placeholders such as {name}, %s, %1\$s or [shortcode] exactly as they are; translate only the human-readable text.\n"
            . "- Keep line breaks and leading or trailing spaces.\n"
            . "- Write natural, fluent text for native readers of the target language, keeping the meaning and tone of the source.\n"
            . "- Terms from Vietnamese spiritual and divination culture (for example tử vi, phong thủy, quẻ, can chi) may keep the Vietnamese term with a short explanation in parentheses the first time it appears in a value, if there is no good equivalent.\n"
            . "- Do not add notes, explanations or Markdown.";
        if (trim($this->config['tone']) !== '') {
            $prompt .= "\nStyle: " . trim($this->config['tone']);
        }
        if (trim($this->config['glossary']) !== '') {
            $prompt .= "\nGlossary (source = target; a term with no target is kept unchanged):\n" . trim($this->config['glossary']);
        }

        return $prompt;
    }

    private function request(array $payload, array $htmlKeys, string $fromName, string $toName): array
    {
        $system = $this->systemPrompt($fromName, $toName);
        $user = (empty($htmlKeys) ? '' : 'Keys containing HTML: ' . implode(', ', $htmlKeys) . "\n\n")
            . json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

        foreach ($payload as $text) {
            $this->charsSent += mb_strlen($text);
        }

        $provider = $this->config['provider'];
        $text = $this->{'call' . ucfirst($provider)}($system, $user);
        ++$this->requests;

        $data = self::parseJson($text);
        foreach ($payload as $key => $source) {
            if (!isset($data[$key]) or !is_string($data[$key])) {
                throw new RuntimeException('AI answer is missing key ' . $key);
            }
        }

        return $data;
    }

    /**
     * Lấy đối tượng JSON trong câu trả lời, kể cả khi AI bọc trong ```json
     */
    public static function parseJson(string $text): array
    {
        $start = strpos($text, '{');
        $end = strrpos($text, '}');
        if ($start === false or $end === false or $end < $start) {
            throw new RuntimeException('AI answer is not JSON');
        }
        $data = json_decode(substr($text, $start, $end - $start + 1), true);
        if (!is_array($data)) {
            throw new RuntimeException('AI answer is not valid JSON');
        }

        return $data;
    }

    private function callAnthropic(string $system, string $user): string
    {
        $model = $this->config['model'];
        $body = [
            'model' => $model,
            'max_tokens' => 16000,
            'system' => $system,
            'messages' => [['role' => 'user', 'content' => $user]]
        ];
        $headers = [
            'x-api-key: ' . $this->config['api_key'],
            'anthropic-version: 2026-10-21'
        ];
        // Các model Claude thế hệ 5 nhận mức effort; dịch thuật để mức thấp cho nhanh và rẻ
        if (preg_match('/^claude-(opus|sonnet|fable|haiku)-5/', $model) and in_array($this->config['effort'], ['low', 'medium', 'high', 'xhigh', 'max'], true)) {
            $body['output_config'] = ['effort' => $this->config['effort']];
        }
        // Khi bộ lọc an toàn từ chối, cho máy chủ tự chuyển sang model dự phòng phù hợp
        if (preg_match('/^claude-(opus|sonnet|fable)-5/', $model) and empty($this->config['api_url'])) {
            $headers[] = 'anthropic-beta: server-side-fallback-2026-07-01';
            $body['fallbacks'] = 'default';
        }
        $base = rtrim($this->config['api_url'] ?: 'https://api.anthropic.com', '/');
        $res = $this->post($base . '/v1/messages', $headers, $body);

        $stop = $res['stop_reason'] ?? '';
        if ($stop === 'refusal') {
            throw new RuntimeException('AI declined to translate this content');
        }
        if ($stop === 'max_tokens') {
            throw new RuntimeException('AI answer was cut off (too long)');
        }
        $text = '';
        foreach ($res['content'] ?? [] as $block) {
            if (($block['type'] ?? '') === 'text') {
                $text .= $block['text'];
            }
        }

        return $text;
    }

    private function callOpenai(string $system, string $user): string
    {
        $base = rtrim($this->config['api_url'] ?: 'https://api.openai.com/v1', '/');
        $headers = [];
        $this->config['api_key'] !== '' && $headers[] = 'Authorization: Bearer ' . $this->config['api_key'];
        $res = $this->post($base . '/chat/completions', $headers, [
            'model' => $this->config['model'],
            'messages' => [
                ['role' => 'system', 'content' => $system],
                ['role' => 'user', 'content' => $user]
            ]
        ]);
        $choice = $res['choices'][0] ?? [];
        if (($choice['finish_reason'] ?? '') === 'length') {
            throw new RuntimeException('AI answer was cut off (too long)');
        }

        return (string) ($choice['message']['content'] ?? '');
    }

    private function callGemini(string $system, string $user): string
    {
        $base = rtrim($this->config['api_url'] ?: 'https://generativelanguage.googleapis.com/v1beta', '/');
        $res = $this->post($base . '/models/' . rawurlencode($this->config['model']) . ':generateContent', ['x-goog-api-key: ' . $this->config['api_key']], [
            'systemInstruction' => ['parts' => [['text' => $system]]],
            'contents' => [['role' => 'user', 'parts' => [['text' => $user]]]],
            'generationConfig' => ['responseMimeType' => 'application/json']
        ]);
        $text = '';
        foreach ($res['candidates'][0]['content']['parts'] ?? [] as $part) {
            $text .= $part['text'] ?? '';
        }
        if ($text === '' and !empty($res['promptFeedback']['blockReason'])) {
            throw new RuntimeException('AI declined to translate this content');
        }

        return $text;
    }

    private function post(string $url, array $headers, array $body): array
    {
        if (!function_exists('curl_init')) {
            throw new RuntimeException('PHP curl extension is required');
        }
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS | CURLPROTO_HTTP,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => (int) $this->config['timeout'],
            CURLOPT_HTTPHEADER => array_merge(['Content-Type: application/json'], $headers),
            CURLOPT_POSTFIELDS => json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        ]);
        $raw = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($raw === false) {
            throw new RuntimeException('Connection error: ' . $err);
        }
        $data = json_decode((string) $raw, true);
        if ($code < 200 or $code >= 300) {
            $msg = is_array($data) ? ($data['error']['message'] ?? $data['error']['type'] ?? ($data[0]['error']['message'] ?? '')) : '';
            throw new RuntimeException('HTTP ' . $code . ($msg !== '' ? ': ' . mb_substr((string) $msg, 0, 200) : ''));
        }
        if (!is_array($data)) {
            throw new RuntimeException('Invalid response from AI service');
        }

        return $data;
    }
}
