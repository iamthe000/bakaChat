<?php
session_start();

// サイトパスワードは環境変数 BAKACHAT_SITE_PASSWORD で設定する。
// 未設定の場合は登録を無効化する（固定の初期値は置かない）。
define('SITE_PASSWORD', getenv('BAKACHAT_SITE_PASSWORD') ?: null);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRFトークン検証
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', (string)$_POST['csrf_token'])) {
        echo htmlspecialchars("不正なリクエストです。", ENT_QUOTES, 'UTF-8');
        exit;
    }

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $sitePassword = $_POST['site_password'];

    // サイトパスワードの検証
    if (SITE_PASSWORD === null) {
        echo htmlspecialchars("現在、新規登録は受け付けていません。", ENT_QUOTES, 'UTF-8');
        exit;
    }
    if (!hash_equals(SITE_PASSWORD, (string)$sitePassword)) {
        echo htmlspecialchars("サイトパスワードが正しくありません。", ENT_QUOTES, 'UTF-8');
        exit;
    }

    // 入力値バリデーション
    if (!preg_match('/^[a-zA-Z0-9_]{3,32}$/', $username)) {
        echo htmlspecialchars("ユーザーIDは半角英数字とアンダースコア3～32文字で入力してください。", ENT_QUOTES, 'UTF-8');
        exit;
    }
    if (strlen($password) < 6 || strlen($password) > 64) {
        echo htmlspecialchars("パスワードは6～64文字で入力してください。", ENT_QUOTES, 'UTF-8');
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // ユーザー情報を保存するファイル
    $usersFile = '../users.json';
    $users = json_decode(file_get_contents($usersFile), true) ?? [];

    // ユーザーがすでに存在するか確認
    foreach ($users as $user) {
        if ($user['username'] === $username) {
            echo htmlspecialchars("そのユーザーIDはすでに使われています。", ENT_QUOTES, 'UTF-8');
            exit;
        }
    }

    // 新しいユーザーを追加
    $users[] = [
        'username' => $username,
        'password' => $hashedPassword,
        'email' => '',  // 空のメールアドレス
        'birthday' => '' // 空の誕生日
    ];

    // ユーザー情報を保存
    file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    // 登録完了後、index.phpにリダイレクト
    header('Location: ../index.php');
    exit;
}
?>
