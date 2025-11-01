<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Somany Institute of Technology and Management</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="<?= base_url('public/admin/')?>images/favicon.png">
    <?php $header=all_header()?>
    <?php foreach($header as $header_){?>
    <link rel="stylesheet" href="<?= $header_?>">
    <?php }?>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
</head>
<style>
.costume_action {
    padding: 1px 5px;
}

.table td {
    padding: 0 .75rem;
}

.remove_x {
    float: right;
    position: absolute;
    right: 3%;
    top: 2%;
    background-color: red;
    color: #fff;
    padding: 5px;
}
</style>

<body id="page-top">

    <!--*******************
        Preloader start
    ********************-->
    <div id="preloader">
        <div class="sk-three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    <!--*******************
        Preloader end
    ********************-->

    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="wrapper">