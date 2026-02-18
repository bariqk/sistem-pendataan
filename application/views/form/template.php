<!DOCTYPE html>
<html lang="id">
<?php
if (isset($_POST['jml'])) {
  $jml = $_POST['jml'];
}
?>

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="<?= base_url('assets/') ?>form/style.css">
  <link href="https://fonts.googleapis.com/css?family=Raleway" rel="stylesheet">
  <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">

  <title>Formulir Pendataan Penduduk </title>
</head>
<style>
  #regForm {
    padding: 0px;
    width: 100%;
    min-width: 300px;
  }

  /* Hide all steps by default: */
  .tab {
    display: none;
  }

  button {
    background-color: #04AA6D;
    color: #ffffff;
    border: none;
    padding: 10px 20px;
    font-size: 17px;
    font-family: Raleway;
    cursor: pointer;
  }

  button:hover {
    opacity: 0.8;
  }

  #prevBtn {
    background-color: #bbbbbb;
  }

  .btn-menu {
    background-color: #1c396b;
    padding: 0px 10px;
    /* font-size: 17px;
    font-family: Raleway; */
    border-radius: 10px;
    color: white;
    margin: 20px 0px;
    position: center;
    line-height: 2.5;
    text-decoration: none;
    white-space: nowrap;
    justify-content: center;
    display: flex;
  }

  .validation {
    color: red;
    font-size: 12px;
    margin-top: -8px;
    margin-bottom: -8px;
  }

  .input-field {
    margin-bottom: 10px !important;
  }

  .div_status {
    padding: 10px;
    margin: 10px;
    border: 2px solid #1c396b;
  }

  .status {
    font-size: 14px;
    font-weight: bold;
    color: #1c396b;
  }
</style>

<body>
  <div style="display: flex;">
    <div class="container" style="left:0;top:2; max-width:250px;background:white;text-align:center">
      <a href="<?= base_url(''); ?>">
        <img src="<?= base_url('assets/landingPage/images/') ?>logo.png" alt="logo" width="80px">
      </a>
      <ul>

        <a href="<?= base_url('form') ?>" type="button" class="btn-menu"><?= $data_keluarga; ?></a>
        <a href="<?= base_url('form/data_anggota') ?>" type="button" class="btn-menu" <?= $nav_status; ?>><?= $data_anggota; ?></a>
        <a href="<?= base_url('form/profil_user') ?>" type="button" class="btn-menu">Profil User</a>
        <a href="<?= base_url('auth/logout_user') ?>" type="button" class="btn-menu">Log Out</a>
      </ul>

    </div>