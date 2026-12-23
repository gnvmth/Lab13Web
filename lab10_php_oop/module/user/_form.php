<?php
function buatFormUser(array $values, array $errors, $submitLabel, $denganPassword = false)
{
    $form = new Form("", $submitLabel);
    $form->addHidden("csrf_token", csrf_token());
    $form->addField("nama", "Nama Lengkap", "text", [], ["required" => true, "maxlength" => 100]);
    $form->addField("email", "Email", "email", [], ["required" => true, "maxlength" => 120]);
    if ($denganPassword) {
        $form->addField("password", "Password (min. 8 karakter)", "password", [], ["required" => true, "minlength" => 8]);
    }
    $form->setValues($values);
    $form->setErrors($errors);
    return $form;
}

function prosesUser(Database $db, $id = null)
{
    $nama  = trim((string)($_POST["nama"] ?? ""));
    $email = trim((string)($_POST["email"] ?? ""));
    $err = [];
    if (!csrf_verify())                                  return ["nama" => "Token keamanan tidak valid."];
    if ($nama === "")                                    $err["nama"] = "Nama wajib diisi.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))      $err["email"] = "Email harus valid.";
    $password = (string)($_POST["password"] ?? "");
    if ($id === null && strlen($password) < 8)           $err["password"] = "Password minimal 8 karakter.";
    if ($err) return $err;
    try {
        // Tambah pengguna: password di-hash, role otomatis 'user' (admin hanya via phpMyAdmin)
        if ($id === null) $db->registerUser($nama, $email, password_hash($password, PASSWORD_DEFAULT));
        else              $db->update("users", ["nama" => $nama, "email" => $email], ["id" => (int)$id]);
    } catch (mysqli_sql_exception $ex) {
        if ((int)$ex->getCode() === 1062) return ["email" => "Email sudah terdaftar."];
        throw $ex;
    }
    return [];
}
?>
