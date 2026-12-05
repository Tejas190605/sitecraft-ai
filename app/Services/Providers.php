<?php
namespace App\Services;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use RuntimeException;
class Providers {
 private function verifyOption(): string|bool {
  $ca = getenv('CURL_CA_BUNDLE');
  return ($ca && is_file($ca)) ? $ca : true;
 }
 private function formatHttpError(string $provider, int $status): RuntimeException {
  return match (true) {
   $status === 429 => new RuntimeException($provider . ' rate limit or quota exceeded (HTTP 429). Wait a moment and retry.'),
   in_array($status, [401, 403], true) => new RuntimeException($provider . ' authentication failed (HTTP ' . $status . '). Check API key configuration.'),
   $status >= 500 => new RuntimeException($provider . ' service is temporarily unavailable (HTTP ' . $status . '). Retry shortly.'),
   default => new RuntimeException($provider . ' request failed (HTTP ' . $status . '). Check configuration and retry.'),
  };
 }
 public function gemini(string $instruction, string $data, ?array $media = null): array {
  $key = config('sitecraft.gemini_key');
  if (!$key) throw new RuntimeException('Gemini API key is missing. Configure GEMINI_API_KEY.');
  $model = config('sitecraft.gemini_model');
  if (!preg_match('/^[a-zA-Z0-9._-]+$/', $model)) throw new RuntimeException('Invalid model configuration.');
  $parts = [['text' => $data]];
  if ($media) $parts[] = ['inlineData' => ['mimeType' => $media['mime'], 'data' => $media['data']]];
  try {
   $r = Http::withOptions(['verify' => $this->verifyOption()])
    ->withHeaders(['x-goog-api-key' => $key])
    ->acceptJson()
    ->timeout(90)
    ->post('https://generativelanguage.googleapis.com/v1beta/models/' . $model . ':generateContent', [
     'systemInstruction' => ['parts' => [['text' => $instruction]]],
     'contents' => [['role' => 'user', 'parts' => $parts]],
     'generationConfig' => ['responseMimeType' => 'application/json', 'temperature' => 0.2],
    ]);
  } catch (ConnectionException $e) {
   throw new RuntimeException('Gemini connection timed out or failed. Check network access and retry.');
  }
  if (!$r->successful()) throw $this->formatHttpError('Gemini', $r->status());
  $text = collect($r->json('candidates.0.content.parts', []))
   ->filter(fn($p) => empty($p['thought']))
   ->pluck('text')
   ->implode('');
  $text = trim(preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim($text)) ?? $text);
  $result = json_decode($text, true);
  if (!is_array($result)) throw new RuntimeException('Gemini did not return valid JSON. Retry the operation.');
  return $result;
 }
 public function tavily(string $endpoint, array $payload): array {
  $key = config('sitecraft.tavily_key');
  if (!$key) throw new RuntimeException('Tavily API key is missing. Configure TAVILY_API_KEY.');
  if (!in_array($endpoint, ['search', 'extract'], true)) throw new RuntimeException('Unsupported endpoint.');
  try {
   $r = Http::withOptions(['verify' => $this->verifyOption()])
    ->withToken($key)
    ->acceptJson()
    ->timeout(40)
    ->post('https://api.tavily.com/' . $endpoint, $payload);
  } catch (ConnectionException $e) {
   throw new RuntimeException('Research service connection timed out or failed. Check network access and retry.');
  }
  if (!$r->successful()) throw $this->formatHttpError('Research service', $r->status());
  return $r->json() ?? [];
 }
}
