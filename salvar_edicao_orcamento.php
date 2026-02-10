<?php
require "conexao.php";

$id = intval($_POST["id_orcamento"] ?? 0);
if ($id <= 0) {
  die("ID inválido.");
}

function esc($conn, $v) {
  return mysqli_real_escape_string($conn, $v ?? "");
}

$nome_contato     = esc($conn, $_POST["nome_contato"] ?? "");
$telefone_contato = esc($conn, $_POST["telefone_contato"] ?? "");
$finalidade       = esc($conn, $_POST["finalidade"] ?? "");
$tipo_material    = esc($conn, $_POST["tipo_material"] ?? "");
$acabamento       = esc($conn, $_POST["acabamento"] ?? "");
$estilo           = esc($conn, $_POST["estilo"] ?? "");
$funcionalidades  = esc($conn, $_POST["funcionalidades"] ?? "");
$restricoes       = esc($conn, $_POST["restricoes"] ?? "");

$altura_cm        = $_POST["altura_cm"] !== "" ? floatval($_POST["altura_cm"]) : "NULL";
$largura_cm       = $_POST["largura_cm"] !== "" ? floatval($_POST["largura_cm"]) : "NULL";
$profundidade_cm  = $_POST["profundidade_cm"] !== "" ? floatval($_POST["profundidade_cm"]) : "NULL";

$prazo_entrega = $_POST["prazo_entrega"] ?? "";
$prazo_sql = ($prazo_entrega !== "") ? "'" . esc($conn, $prazo_entrega) . "'" : "NULL";

$sql = "
  UPDATE orcamento SET
    nome_contato='$nome_contato',
    telefone_contato='$telefone_contato',
    finalidade='$finalidade',
    tipo_material='$tipo_material',
    acabamento='$acabamento',
    estilo='$estilo',
    funcionalidades='$funcionalidades',
    restricoes='$restricoes',
    altura_cm=$altura_cm,
    largura_cm=$largura_cm,
    profundidade_cm=$profundidade_cm,
    prazo_entrega=$prazo_sql
  WHERE id_orcamento=$id
";

if (!mysqli_query($conn, $sql)) {
  die("Erro ao salvar: " . mysqli_error($conn));
}

header("Location: adm.php#pendentes");
exit;
