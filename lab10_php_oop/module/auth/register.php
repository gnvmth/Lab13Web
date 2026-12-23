<?php
// module/auth/register.php - Registrasi pengguna (role selalu 'user')
if (Auth::check()) redirect("dashboard/index");

$db = new Database();
$values = []; $errors = []; $pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama       = trim((string)($_POST["nama"] ?? ""));
    $email      = trim((string)($_POST["email"] ?? ""));
    $password   = (string)($_POST["password"] ?? "");
    $konfirmasi = (string)($_POST["konfirmasi"] ?? "");
    $values = ["nama" => $nama, "email" => $email];

    if (!csrf_verify()) {
        $pesan = "Token keamanan tidak valid. Muat ulang halaman.";
    } elseif ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (strlen($password) < 8) {
        $errors["password"] = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $errors["konfirmasi"] = "Konfirmasi password tidak sama.";
    } else {
        try {
            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $db->registerUser($nama, $email, $hash);
                flash_set("success", "Registrasi berhasil. Silakan login.");
                redirect("auth/login");
            }
        } catch (mysqli_sql_exception $ex) {
            error_log($ex->getMessage());
            $pesan = ((int)$ex->getCode() === 1062)
                ? "Email sudah terdaftar."
                : "Terjadi kesalahan pada proses registrasi.";
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}

$form = new Form("", "Daftar");
$form->addHidden("csrf_token", csrf_token());
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true, "maxlength" => 100]);
$form->addField("email", "Email", "email", [], ["required" => true, "maxlength" => 120]);
$form->addField("password", "Password", "password", [], ["required" => true, "minlength" => 8]);
$form->addField("konfirmasi", "Konfirmasi Password", "password", [], ["required" => true, "minlength" => 8]);
$form->setValues($values);
$form->setErrors($errors);
?>
<h2>Registrasi Pengguna</h2>
<?php if ($pesan !== ""): ?><div class="alert alert-error"><?= e($pesan) ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="<?= e(BASE_URL) ?>auth/login">Sudah punya akun? Login</a></p>
