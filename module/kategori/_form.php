<?php if (!defined("BASE_URL")) { http_response_code(403); exit; }
function kategori_validasi($nama)
{
    $err = [];
    if ($nama === "") $err["nama"] = "Nama kategori wajib diisi.";
    elseif (mb_strlen($nama) > 50) $err["nama"] = "Nama kategori maksimal 50 karakter.";
    return $err;
}

function kategori_build_form($label, $nama, $errors)
{
    $form = new Form("", $label);
    $form->addField("csrf", "", "hidden", [], ["default" => csrf_token()]);
    $form->addField("nama", "Nama Kategori", "text", [], ["required" => true, "default" => $nama]);
    $form->setErrors($errors);
    return $form;
}
