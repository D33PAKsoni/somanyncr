<!DOCTYPE html>
<html lang="en" class="h-100">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login</title>
    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon.png">
    <?php $header=all_header()?>
    <?php foreach($header as $header_){?>
    <link rel="stylesheet" href="<?= $header_?>">
    <?php }?>
</head>




<body class="bg-gradient-primary">

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <style>
                            .bg-login-image {
                                background: url(<?= base_url('public/logo4.png')?>);
                                background-position: center;
                                background-size: contain;
                                background-repeat: no-repeat;
                                width: 50px;
                            }
                            </style>
                            <div class="col-lg-6 d-none d-lg-block bg-login-image"></div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">Welcome Back!</h1>
                                    </div>
                                    <div class="row">
                                        <?php echo validation_errors('<div class="col-12 col-md-12 col-lg-12"><div class="alert alert-danger alert-dismissible" role="alert"><button type="button" class="close" data-dismiss="alert">&times;</button>', '</div></div>'); ?>
                                        <?= get_alert()?>
                                        <form action="<?=base_url('login')?>" method="post">
                                            <div class="form-group">
                                                <label><strong>User ID(<small>Like as Email/Mobile
                                                            no</small>)</strong></label>
                                                <input type="text" class="form-control"
                                                    value="<?php if(isset($_COOKIE["loginId"])) { echo $_COOKIE["loginId"]; } ?>"
                                                    name='email'>
                                            </div>
                                            <div class="form-group">
                                                <label><strong>Password</strong></label>
                                                <input type="password" class="form-control"
                                                    value="<?php if(isset($_COOKIE["loginPass"])) { echo $_COOKIE["loginPass"]; } ?>"
                                                    name='password'>
                                            </div>
                                            <div class="form-row d-flex justify-content-between mt-4 mb-2">
                                                <div class="form-group">
                                                    <div class="custom-control custom-checkbox ml-1">
                                                        <input type="checkbox" <?php if(isset($_COOKIE["loginId"])) { ?>
                                                            checked="checked" <?php } ?> name='remember'
                                                            class="custom-control-input" id="basic_checkbox_1">
                                                        <label class="custom-control-label"
                                                            for="basic_checkbox_1">Remember my preference</label>
                                                    </div>
                                                </div>
                                                <!-- <div class="form-group">
                                                <a href="#">Forgot Password?</a>
                                            </div> -->

                                                <div class=" form-group text-center">
                                                    <button type="submit" class="btn btn-primary btn-block">Sign me
                                                        in</button>
                                                </div>
                                            </div>
                                        </form>
                                        <hr>
                                        <!-- <div class="text-center">
                                        <a class="small" href="#">Create an Account!</a>
                                    </div> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>

        <!--**********************************
        Scripts
    ***********************************-->
        <!-- Required vendors -->
        <?php $footer=all_footer()?>
        <?php foreach($footer as $footer_){?>
        <script type="text/javascript" src="<?=$footer_?>"></script>
        <?php }?>
</body>

</html>