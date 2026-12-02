<?php if (!defined("BASE_URL")) { http_response_code(403); exit; }
// Fungsi bantu bersama untuk tambah & ubah artikel (bukan route)

function artikel_tag_opsi()
{
    return ["PHP" => "PHP", "MySQL" => "MySQL", "OOP" => "OOP", "Web" => "Web"];
}

function artikel_status_opsi()
{
    return ["draft" => "Draft", "publish" => "Publish"];
}

function artikel_opsi_kategori($db)
{
    $opsi = ["" => "-- Tanpa kategori --"];
    foreach ($db->getAllKategori() as $k) $opsi[$k["id"]] = $k["nama"];
    return $opsi;
}

function artikel_nilai_awal()
{
    return ["judul" => "", "kategori_id" => "", "status" => "draft", "tag" => [], "isi" => ""];
}

function artikel_dari_db($row)
{
    return [
        "judul"       => $row["judul"],
        "kategori_id" => (string)($row["kategori_id"] ?? ""),
        "status"      => $row["status"],
        "tag"         => $row["tag"] === "" ? [] : explode(",", $row["tag"]),
        "isi"         => $row["isi"],
    ];
}

function artikel_input()
{
    $tag = $_POST["tag"] ?? [];
    return [
        "judul"       => trim((string)($_POST["judul"] ?? "")),
        "kategori_id" => trim((string)($_POST["kategori_id"] ?? "")),
        "status"      => (string)($_POST["status"] ?? ""),
        "tag"         => is_array($tag) ? array_values(array_filter($tag, "is_string")) : [],
        "isi"         => trim((string)($_POST["isi"] ?? "")),
    ];
}

/** Validasi sisi server. Mengembalikan array error per field. */
function artikel_validasi($in, $opsiKategori)
{
    $err = [];
    if ($in["judul"] === "") $err["judul"] = "Judul wajib diisi.";
    elseif (mb_strlen($in["judul"]) > 150) $err["judul"] = "Judul maksimal 150 karakter.";

    if ($in["kategori_id"] !== "" && !array_key_exists($in["kategori_id"], $opsiKategori))
        $err["kategori_id"] = "Kategori tidak valid.";

    if (!array_key_exists($in["status"], artikel_status_opsi()))
        $err["status"] = "Status wajib dipilih.";

    foreach ($in["tag"] as $t) {
        if (!array_key_exists($t, artikel_tag_opsi())) { $err["tag"] = "Tag tidak valid."; break; }
    }

    if ($in["isi"] === "") $err["isi"] = "Isi artikel wajib diisi.";
    return $err;
}

function artikel_build_form($label, $v, $errors, $opsiKategori)
{
    $form = new Form("", $label); // action kosong = kirim ke URL saat ini (termasuk ?id=)
    $form->addField("csrf", "", "hidden", [], ["default" => csrf_token()]);
    $form->addField("judul", "Judul", "text", [], ["required" => true, "default" => $v["judul"]]);
    $form->addField("kategori_id", "Kategori", "select", $opsiKategori, ["default" => $v["kategori_id"]]);
    $form->addField("status", "Status", "radio", artikel_status_opsi(), ["required" => true, "default" => $v["status"]]);
    $form->addField("tag", "Tag", "checkbox", artikel_tag_opsi(), ["default" => $v["tag"]]);
    $form->addField("isi", "Isi", "textarea", [], ["required" => true, "default" => $v["isi"]]);
    $form->setErrors($errors);
    return $form;
}
