<?php

use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use App\Models\ConnectedAccount;
use Illuminate\Support\Facades\Auth;

// 1. SwiftUI 앱이 ASWebAuthenticationSession으로 이 URL을 엽니다.
Route::get('/auth/slack/redirect', function () {
    // 필수 스코프 정의. 요구사항을 모두 충족하려면 많은 스코프가 필요합니다.
    $scopes = [
        'channels:history', 'channels:read', 'chat:write',
        'groups:history', 'groups:read', 'im:history', 'im:read',
        'mpim:history', 'mpim:read', 'users:read', 'team:read'
    ];
    return Socialite::driver('slack')->scopes($scopes)->redirect();
})->name('slack.redirect');

// 2. Slack이 인증 후 이 URL로 콜백합니다.
Route::get('/auth/slack/callback', function () {
    $slackUser = Socialite::driver('slack')->user();

    // 3. 우리 앱의 User와 Slack 계정을 연결합니다.
    // $slackUser->id : Slack 사용자 ID (U12345)
    // $slackUser->token : ⭐️ 가장 중요한 Access Token (xoxp-...)
    // $slackUser->user['team_id'] : 팀 ID (T12345)
    
    // 이미 가입한 유저인지 확인 및 신규 가입 처리
    $user = User::firstOrCreate(
        ['email' => $slackUser->getEmail()],
        ['name' => $slackUser->getName()]
    );

    // ConnectedAccount에 토큰 저장 (매우 중요: 실제론 access_token을 Crypt::encrypt로 암호화)
    $account = ConnectedAccount::updateOrCreate(
        ['user_id' => $user->id, 'provider' => 'slack', 'team_id' => $slackUser->user['team_id']],
        ['access_token' => $slackUser->token, /* 'refresh_token' => ... */]
    );

    // 4. Laravel Sanctum을 통해 이 사용자를 '로그인'시킵니다.
    Auth::login($user);

    // 5. (SPA/모바일의 경우) Sanctum 토큰을 생성하여 반환할 수 있습니다.
    // 여기서는 세션 기반으로 처리하고, SwiftUI가 이 세션을 사용하도록 합니다.
    // 혹은 특정 스킴으로 리디렉션하여 토큰을 전달합니다.
    return redirect('myapp://auth/success'); // 예시 스킴
});

Route::get('/', function () {
    return view('test');
});