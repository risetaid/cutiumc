<?php


    // $maintenance = true;
 // setting maintenance ada di form.php
 // if ($maintenance != true) {
 // require_once 'olahfinger/edit/maintenance_check.php'; // Removed - olahfinger directory deleted

    include('includes/system.php');
    
    $title = 'Login Form - Sistem Cuti dan Izin Onlie';
    $stylebody = 'style="background:#F7F7F7;"';
    
    $error = isset($_GET['error']) ? $_GET['error'] : '';
    switch ($error)
    {
	case 1: $notice = 'NIP dan Password belum diisi!';break;
	case 2: $notice = 'NIP belum diisi!';break;
	case 3: $notice = 'Password belum diisi!';break;
	case 4: $notice = 'NIP dan Password tidak terdaftar!';break;
	default: $notice = '';
    }
    
    $body = <<<EOF
    <div class="">
        <a class="hiddenanchor" id="toregister"></a>
        <a class="hiddenanchor" id="tologin"></a>

        <div id="wrapper">
            <div id="login" class="animate form">
                <section class="login_content">	
                <!-- form -->
                    <form action="processlogin.php" method="POST">
                        <h1>Form Cuti Izin Online</h1>
			<!-- error -->
			    <div class="alert alert-info">
				$notice
			    </div>
			<!-- error -->                        
                        <div>
                            <input type="text" class="form-control" placeholder="NIP" required="" name="NIP"/>
                        </div>
                        <div>
                            <input type="password" class="form-control" placeholder="Password" required="" name="password" />
                        </div>
                        <div>
                            <button type="submit" class="center btn btn-default">Log in</a>
                        </div>
                        <div class="clearfix"></div>
                        <div class="separator">

                            <div>
                                <h1>| |<i class="fa fa-paw" style="font-size: 26px;"></i>| | </h1>
                                <p>(c) 2016-2017 Universitas Ma Chung</p>
                            </div>
                        </div>
                    </form>
                    <!-- form -->
                </section>
            </div>
        </div>
    </div>
EOF;
    
    write($title, $body, $stylebody);
/*	} else {
		?>
<title>Site Maintenance</title>
<style>
  body { text-align: center; padding: 150px; }
  h1 { font-size: 50px; }
  body { font: 20px Helvetica, sans-serif; color: #333; }
  article { display: block; text-align: left; width: 650px; margin: 0 auto; }
  a { color: #dc8100; text-decoration: none; }
  a:hover { color: #333; text-decoration: none; }
</style>

<article>
    <h1>Dalam Perbaikan</h1>
    <div>
        <p>Aplikasi cuti untuk sementara tidak dapat digunakan.</p>
        <p>&mdash; PSDM Universitas Ma Chung</p>
    </div>
</article>
<?php
	} */
?>