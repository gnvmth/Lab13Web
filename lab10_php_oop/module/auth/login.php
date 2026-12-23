<?php
// module/auth/login.php - Login dengan password_verify()
if (Auth::check()) redirect("dashboard/index");

$pesan = "";
$values = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim((string)($_POST["email"] ?? ""));
    $password = (string)($_POST["password"] ?? "");
    $values = ["email" => $email];

    if (!csrf_verify()) {
        $pesan = "Token keamanan tidak valid. Muat ulang halaman.";
    } else {
        try {
            $db   = new Database();
            $user = $db->findUserByEmail($email);

            if ($user && password_verify($password, $user["password_hash"])) {
                session_regenerate_id(true);          // cegah session fixation
                // Hanya data aman. JANGAN simpan password / password_hash.
                $_SESSION["user"] = [
                    "id"    => (int)$user["id"],
                    "nama"  => $user["nama"],
                    "email" => $user["email"],
                    "role"  => $user["role"],
                ];
                redirect("dashboard/index");
            }
            $pesan = "Email atau password tidak sesuai.";   // pesan generik
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            $pesan = "Terjadi kesalahan saat login.";
        }
    }
}

$form = new Form("", "Login");
$form->addHidden("csrf_token", csrf_token());
$form->addField("email", "Email", "email", [], ["required" => true, "maxlength" => 120]);
$form->addField("password", "Password", "password", [], ["required" => true]);
$form->setValues($values);
?>
<h2>Login</h2>
<?php if ($pesan !== ""): ?><div class="alert alert-error"><?= e($pesan) ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="<?= e(BASE_URL) ?>auth/register">Belum punya akun? Registrasi</a></p>
