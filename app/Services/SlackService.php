<?php

use Illuminate\Support\Facades\Http;

class SlackService
{
    protected $baseUrl = 'https://slack.com/api/';

    // 4. 메시지 보내기
    public function postMessage(string $token, string $channel, string $text)
    {
        $response = Http::withToken($token)
            ->asJson()
            ->post($this->baseUrl . 'chat.postMessage', [
                'channel' => $channel,
                'text' => $text,
            ]);
            
        // ⭐️ 중요: Slack API 속도 제한(Rate Limiting) 처리
        if ($response->status() === 429) {
            $retryAfter = $response->header('Retry-After');
            // 큐에 다시 넣거나(Job), 클라이언트에 에러 반환
            // throw new \Exception('Rate limited. Retry after ' . $retryAfter);
        }

        return $response->json();
    }

    // 2. 채널/DM 목록 가져오기
    public function getConversations(string $token)
    {
        $types = 'public_channel,private_channel,mpim,im';
        $cursor = null; // ⭐️ 중요: Pagination
        $allConversations = [];

        do {
            $response = Http::withToken($token)
                ->get($this->baseUrl . 'users.conversations', [
                    'types' => $types,
                    'limit' => 200, // 최대치
                    'cursor' => $cursor,
                ]);

            if (!$response->json('ok')) {
                // 에러 처리
                break;
            }

            $allConversations = array_merge($allConversations, $response->json('channels'));
            $cursor = $response->json('response_metadata.next_cursor');

        } while ($cursor); // next_cursor가 빌 때까지 반복

        // 3. 여기서 $response->json('channels') 내부의 
        // 'unread_count', 'unread_count_display', 'mention_count' 등이
        // "읽지 않은 메시지 개수" 뱃지의 초기값을 제공합니다.
        
        return $allConversations;
    }
}