<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\SettingModel;

class AIController extends Controller {
    public function generate() {
        if (!isset($_SESSION['user_id'])) $this->json(['error' => 'Unauthorized'], 401);

        $token = $_POST['csrf_token'] ?? '';
        if (!\Core\Security::verifyCsrfToken($token)) {
            $this->json(['error' => 'CSRF Token Verification Failed'], 403);
            return;
        }

        $type = $_POST['type'] ?? 'title'; // 'title' or 'description'
        $url = $_POST['url'] ?? '';

        if (empty($url) || !filter_var($url, FILTER_VALIDATE_URL)) {
            $this->json(['error' => 'Valid URL required']);
            return;
        }

        $settingModel = new SettingModel();
        $api_key = $settingModel->get('ai_api_key');
        $base_url = rtrim($settingModel->get('ai_base_url'), '/');
        $model = $settingModel->get('ai_model');

        if (empty($api_key)) {
            $this->json(['error' => 'AI is not configured by Admin.']);
            return;
        }

        $prompt = "";
        if ($type === 'title') {
            $prompt = "Generate a catchy, highly clickable 4-word title for the following URL. Only output the title, nothing else: " . $url;
        } else {
            $prompt = "Write a 1-sentence engaging description for the following URL. Only output the description: " . $url;
        }

        $data = [
            'model' => $model,
            'messages' => [
                ['role' => 'user', 'content' => $prompt]
            ],
            'temperature' => 0.7
        ];

        $ch = curl_init($base_url . '/chat/completions');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $api_key
        ]);

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpcode == 200) {
            $decoded = json_decode($response, true);
            if (isset($decoded['choices'][0]['message']['content'])) {
                $text = trim($decoded['choices'][0]['message']['content']);
                $this->json(['success' => true, 'result' => $text]);
                return;
            }
        }

        $this->json(['error' => 'Failed to generate AI content. Ensure API key is valid.']);
    }
}
