<?php
	
    include('includes/system.php');
	include('func.php');

    if ($NIP==0 || $NIP=='') {
		header('Location: index.php');
		die('Login required');
	}
		
    $title = 'Izin & Cuti Daring - Universitas Ma Chung';
    $stylebody = 'class="nav-md"';
    
    $addcssjs = '<!-- editor -->
    <link href="http://netdna.bootstrapcdn.com/font-awesome/3.0.2/css/font-awesome.css" rel="stylesheet">
    <link href="css/editor/external/google-code-prettify/prettify.css" rel="stylesheet">
    <link href="css/editor/index.css" rel="stylesheet">
    <!-- select2 -->
    <link href="css/select/select2.min.css" rel="stylesheet">
    <!-- switchery -->
    <link rel="stylesheet" href="css/switchery/switchery.min.css" />';
    
    $sidebar = get_sidebar();
    $topmenu = get_topmenu();
    $loadnews = get_loadnews();
	
	//print_r($_POST);
	
	$id = isset($_POST['id']) ? $_POST['id'] : '';
    $search_nip = isset($_POST['search_nip']) ? $_POST['search_nip'] : '';
	$search_nama = isset($_POST['search_nama']) ? $_POST['search_nama'] : '';
    $search_periode = isset($_POST['search_periode']) ? $_POST['search_periode'] : '';
	$submit = isset($_POST['search']) ? $_POST['search'] : '';
	$approval = '';
	
	
	
	$listperiode = '<input type="hidden" name="search_periode" value="'.$gperiode_awal.'|'.$gperiode_akhir.'">';
	
	$arr_where = array();
	$arr_where[] = "isapprove<3";
	
	if($search_nip)
	{
		$arr_where[] = "employee.nip = '$search_nip'";
	}
	if($search_nama)
	{
		
		$arr_where[] = "employee.namalengkap LIKE '$search_nama%'";
	}
	
	if($search_periode)
	{
		list($periode_awal, $periode_akhir) = explode('|', $search_periode);
		$arr_where[] = "(izin.tanggalizin >= '$periode_awal' AND izin.tanggalizin <= '$periode_akhir')";
	}
	
	if($priviledge == 1)
	{
		$qu = mysqli_query($con, "SELECT nip FROM approval WHERE approvedby1 ='$NIP' OR approvedby2 ='$NIP' ORDER BY nip ASC");
		$arr_nip = array();
		while ($data = mysqli_fetch_array($qu))
		{
			$arr_nip[] = $data['nip'];
		}
		$arr_nip[] = $NIP;
		$tempnip = implode("','", $arr_nip);
		$arr_where[] = "employee.nip IN ('$tempnip')";

	}
	elseif($priviledge == 0)
	{
		$arr_where[] = "employee.nip = '$_SESSION[NIP]'";
	}
	
	$where = implode(" AND ", $arr_where);
	$where = $where ? 'WHERE ' . $where : $where;
	
	$content = '';
	
	$query = mysqli_query($con,"SELECT * FROM izin INNER JOIN employee 
	ON izin.nip = employee.nip $where ORDER BY id DESC");
	//echo "SELECT * FROM izin INNER JOIN employee ON izin.nip = employee.nip $where";
	//echo $NIP;
 
	$no = 1;
	$sisa = 12 * 8 * 60;
	$sisacuti = '';
	$info_nama = '';
	$info_nip = $search_nip;
	while ($data = mysqli_fetch_array($query)) {
		$info_nama = $data['namalengkap'];
		$date=date_create($data['tanggalizin']);
		$jamawal = date_format(date_create($data['jamawal']),'H:i'); 
		$jamakhir = date_format(date_create($data['jamakhir']),'H:i');
		
		switch($data['jenis'])
		{
			case 1:
				$jenis = '[izin] tugas';
				break;
			case 2:
				$jenis = '[izin] sakit';
				break;
			case 3:
				$jenis = '[izin] absen';
				break;
			case 4:
				$jenis = '[cuti] umum';
				break;
			case 6:
				$jenis = '[izin] cuti habis/tidak memiliki cuti';
				break;				
			default:
				$jenis = '[cuti] khusus';
		}

		$app1 = $data['approvedby'];
		$p = mysqli_query($con, "SELECT namalengkap FROM employee WHERE nip = '$app1' ");
        if(mysqli_num_rows($p) == 1){
                $data2 = mysqli_fetch_array($p);
                $namaapproval = $data2['namalengkap'];
            }
			
		$app1 = $data['nip'];
		$p = mysqli_query($con, "SELECT namalengkap FROM employee WHERE nip = '$app1' ");
        if(mysqli_num_rows($p) == 1){
                $data2 = mysqli_fetch_array($p);
                $namaemp = $data2['namalengkap'];
            }


		$content .= '<tr>
			<td>'.$no.'</td>
			<td width ="100px">'. $namaemp . ' ('.$data['nip'].')</td>
			<td width ="50px">'.date_format($date,'d-m-Y').'</td>
			<td width ="50px">'.$jamawal.' - '.$jamakhir.'</td>
			<td width ="120px">'.$jenis.'</td>
			<td width ="100px">'.$data['keterangan'].'<br />'.($data['linksurattugas'] ? '<hr /><a href="upload/'.$data['linksurattugas'].'" target="_blank"><img src="upload/'.$data['linksurattugas'].'" width="150" /></a>' : '').'</td>
			<td width ="100px">'.($data['isapprove'] == 0 ? '<span>waiting</span>' : 
			                     ($data['isapprove'] == 1 ? '<span class="text-success">approved</span>' : '<span class="text-danger">disapproved</span>')).'</td>
			<td width ="100px">'.$namaapproval.' (' . $data['approvedby'] . ')</td>
		</tr>';
		$no++;
		
		if($data['isapprove'] == 1 && $data['cuti'] == 1)
		{
			$waktuijin = $data['waktuijin'];
			$sisa -= $waktuijin;
		}
	}
	
	$info_employee = '';
	if($submit)
	{
		if($no > 1)
		{
			
			$sisa = get_sisacutiint_nip($search_nip);
			if ($sisa <= 0) $sisa = 0; 
			$menit = $sisa%(60*8); //sisa menit
			$jam = $menit/60;
			$jamkonv = (int)$jam; //sisa jam
			$hari = $sisa/(60*8);
			$harikonv = (int)$hari;
			$sisacuti .= "Sisa Cuti Anda ".$harikonv." Hari ".$jamkonv." Jam<br><br />";
			$info_employee = 'NIP : ' . $info_nip . '<br />
			Nama : '.$info_nama.'<br />'
			.$sisacuti;
		}
		else
		{
			$info_employee = 'Data yang Anda cari tidak ditemukan<br />';
		}
	}
	
	$searchform = '';
	if($priviledge <> 0)
	{
		$searchform = '<div class="row">
						<div class="col-md-12 col-sm-12 col-xs-12">
							<form method="POST" action="quickhistory.php">
								NIP : <input type="text" name="search_nip" value="'.$search_nip.'" />
								Nama : <input type="text" name="search_nama" value="'.$search_nama.'" />
								'.$listperiode.'
								<input class="btn btn-primary" type="submit" name="search" value="Search" />
							</form>
						</div>
					</div>
					<div class="clearfix"></div>';
	}
    
    $body = <<<EOF
	<div class="container body">


        <div class="main_container">

            <div class="col-md-3 left_col">
                <div class="left_col scroll-view">
					$sidebar

                    <!-- /menu footer buttons -->
                    
                    <div class="sidebar-footer hidden-small">
                        <a data-toggle="tooltip" data-placement="top" title="Settings">
                            <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
                        </a>
                        <a data-toggle="tooltip" data-placement="top" title="FullScreen">
                            <span class="glyphicon glyphicon-fullscreen" aria-hidden="true"></span>
                        </a>
                        <a data-toggle="tooltip" data-placement="top" title="Lock">
                            <span class="glyphicon glyphicon-eye-close" aria-hidden="true"></span>
                        </a>
                        <a data-toggle="tooltip" data-placement="top" title="Logout">
                            <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
                        </a>
                    </div>
                    <!-- /menu footer buttons -->
                    
                </div>
            </div>



            <!-- top navigation -->
            
            $topmenu
            
            <!-- /top navigation -->
   
            <!-- page content -->
            <div class="right_col" role="main">
                <div class="">
					$approval
                    <div class="page-title">
                        <div class="title_left">
                            <h3>Daftar Permohonan Izin & Cuti</h3>
                        </div>
                    </div>
                    <div class="clearfix"></div>
					$searchform
					<div class="row">
						<div class="col-md-12 col-sm-12 col-xs-12">
							$info_employee
						</div>
					</div>
					<div class="clearfix"></div>
                    <div class="row">
						<div class="clearfix"></div>
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="x_panel">
                                <div class="x_content" id="paging">
                                    <table class="table table-striped responsive-utilities jambo_table bulk_action">
                                        <thead>
                                            <tr class="headings">
                                                <th class="column-title" width="50px">No. </th>
                                                <th class="column-title" width="100px">Nama (NIP) </th>
                                                <th class="column-title" width="120px">Tanggal </th>
                                                <th class="column-title" width="120px">Jam </th>
												<th class="column-title" width="120px">Jenis </th>
                                                <th class="column-title" width="350px">Keterangan </th>
                                                <th class="column-title" width="100px">Status </th>
                                                <th class="column-title" width="100px">By </th>
											</tr>
										</thead>

                            			<tbody>
											$content
										</tbody>
                                    </table>
									<div class="my-navigation">
										<div class="simple-pagination-first"></div>
										<div class="simple-pagination-previous"></div>
										<div class="simple-pagination-page-numbers"></div>
										<div class="simple-pagination-next"></div>
										<div class="simple-pagination-last"></div>
									</div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
		</div>
            <!-- /page content -->

                <!-- footer content -->
                <footer>
                    <div class="">
                        <p class="pull-right">|
                            <span class="lead"> <i class="fa fa-paw"></i> </span> |
                        </p>
                    </div>
                    <div class="clearfix"></div>
                </footer>
                <!-- /footer content -->

            </div>

    </div>

        <div id="custom_notifications" class="custom-notifications dsp_none">
            <ul class="list-unstyled notifications clearfix" data-tabbed_notifications="notif-group">
            </ul>
            <div class="clearfix"></div>
            <div id="notif-group" class="tabbed_notifications"></div>
        </div>

        <script src="js/bootstrap.min.js"></script>

        <!-- chart js -->
        <script src="js/chartjs/chart.min.js"></script>
        <!-- bootstrap progress js -->
        <script src="js/progressbar/bootstrap-progressbar.min.js"></script>
        <script src="js/nicescroll/jquery.nicescroll.min.js"></script>
        <!-- icheck -->
        <script src="js/icheck/icheck.min.js"></script>
        <!-- tags -->
        <script src="js/tags/jquery.tagsinput.min.js"></script>
        <!-- switchery -->
        <script src="js/switchery/switchery.min.js"></script>
        <!-- daterangepicker -->
        <script type="text/javascript" src="js/moment.min2.js"></script>
        <script type="text/javascript" src="js/datepicker/daterangepicker.js"></script>
        <!-- richtext editor -->
        <script src="js/editor/bootstrap-wysiwyg.js"></script>
        <script src="js/editor/external/jquery.hotkeys.js"></script>
        <script src="js/editor/external/google-code-prettify/prettify.js"></script>
        <!-- select2 -->
        <script src="js/select/select2.full.js"></script>
        <!-- form validation -->
        <script type="text/javascript" src="js/parsley/parsley.min.js"></script>
        <!-- textarea resize -->
        <script src="js/textarea/autosize.min.js"></script>
        <script>
            autosize($('.resizable_textarea'));
        </script>
        <!-- Autocomplete -->
        <script type="text/javascript" src="js/autocomplete/countries.js"></script>
        <script src="js/autocomplete/jquery.autocomplete.js"></script>
        <script type="text/javascript">
            $(function () {
                'use strict';
                var countriesArray = $.map(countries, function (value, key) {
                    return {
                        value: value,
                        data: key
                    };
                });
                // Initialize autocomplete with custom appendTo:
                $('#autocomplete-custom-append').autocomplete({
                    lookup: countriesArray,
                    appendTo: '#autocomplete-container'
                });
            });
        </script>
        <script src="js/custom.js"></script>


        <!-- select2 -->
        <script>
            $(document).ready(function () {
                $(".select2_single").select2({
                    placeholder: "Select a state",
                    allowClear: true
                });
                $(".select2_group").select2({});
                $(".select2_multiple").select2({
                    maximumSelectionLength: 4,
                    placeholder: "With Max Selection limit 4",
                    allowClear: true
                });
            });
        </script>
        <!-- /select2 -->
        <!-- input tags -->
        <script>
            function onAddTag(tag) {
                alert("Added a tag: " + tag);
            }

            function onRemoveTag(tag) {
                alert("Removed a tag: " + tag);
            }

            function onChangeTag(input, tag) {
                alert("Changed a tag: " + tag);
            }

            $(function () {
                $('#tags_1').tagsInput({
                    width: 'auto'
                });
            });
        </script>
        <!-- /input tags -->
        <!-- form validation -->
        <script type="text/javascript">
            $(document).ready(function () {
                $.listen('parsley:field:validate', function () {
                    validateFront();
                });
                $('#demo-form .btn').on('click', function () {
                    $('#demo-form').parsley().validate();
                    validateFront();
                });
                var validateFront = function () {
                    if (true === $('#demo-form').parsley().isValid()) {
                        $('.bs-callout-info').removeClass('hidden');
                        $('.bs-callout-warning').addClass('hidden');
                    } else {
                        $('.bs-callout-info').addClass('hidden');
                        $('.bs-callout-warning').removeClass('hidden');
                    }
                };
            });

            $(document).ready(function () {
                $.listen('parsley:field:validate', function () {
                    validateFront();
                });
                $('#demo-form2 .btn').on('click', function () {
                    $('#demo-form2').parsley().validate();
                    validateFront();
                });
                var validateFront = function () {
                    if (true === $('#demo-form2').parsley().isValid()) {
                        $('.bs-callout-info').removeClass('hidden');
                        $('.bs-callout-warning').addClass('hidden');
                    } else {
                        $('.bs-callout-info').addClass('hidden');
                        $('.bs-callout-warning').removeClass('hidden');
                    }
                };
            });
            try {
                hljs.initHighlightingOnLoad();
            } catch (err) {}
        </script>
        <!-- /form validation -->
        <!-- editor -->
        <script>
            $(document).ready(function () {
                $('.xcxc').click(function () {
                    $('#descr').val($('#editor').html());
                });
            });

            $(function () {
                function initToolbarBootstrapBindings() {
                    var fonts = ['Serif', 'Sans', 'Arial', 'Arial Black', 'Courier',
                'Courier New', 'Comic Sans MS', 'Helvetica', 'Impact', 'Lucida Grande', 'Lucida Sans', 'Tahoma', 'Times',
                'Times New Roman', 'Verdana'],
                        fontTarget = $('[title=Font]').siblings('.dropdown-menu');
                    $.each(fonts, function (idx, fontName) {
                        fontTarget.append($('<li><a data-edit="fontName ' + fontName + '" style="font-family:\'' + fontName + '\'">' + fontName + '</a></li>'));
                    });
                    $('a[title]').tooltip({
                        container: 'body'
                    });
                    $('.dropdown-menu input').click(function () {
                            return false;
                        })
                        .change(function () {
                            $(this).parent('.dropdown-menu').siblings('.dropdown-toggle').dropdown('toggle');
                        })
                        .keydown('esc', function () {
                            this.value = '';
                            $(this).change();
                        });

                    $('[data-role=magic-overlay]').each(function () {
                        var overlay = $(this),
                            target = $(overlay.data('target'));
                        overlay.css('opacity', 0).css('position', 'absolute').offset(target.offset()).width(target.outerWidth()).height(target.outerHeight());
                    });
                    if ("onwebkitspeechchange" in document.createElement("input")) {
                        var editorOffset = $('#editor').offset();
                        $('#voiceBtn').css('position', 'absolute').offset({
                            top: editorOffset.top,
                            left: editorOffset.left + $('#editor').innerWidth() - 35
                        });
                    } else {
                        $('#voiceBtn').hide();
                    }
                };

                function showErrorAlert(reason, detail) {
                    var msg = '';
                    if (reason === 'unsupported-file-type') {
                        msg = "Unsupported format " + detail;
                    } else {
                        console.log("error uploading file", reason, detail);
                    }
                    $('<div class="alert"> <button type="button" class="close" data-dismiss="alert">&times;</button>' +
                        '<strong>File upload error</strong> ' + msg + ' </div>').prependTo('#alerts');
                };
                initToolbarBootstrapBindings();
                $('#editor').wysiwyg({
                    fileUploadError: showErrorAlert
                });
                window.prettyPrint && prettyPrint();
            });
        </script>
        <script type="text/javascript">
			$(document).ready(function () {
				$('#birthday').daterangepicker({
					singleDatePicker: true,
					calender_style: "picker_4"
				}, function (start, end, label) {
					console.log(start.toISOString(), end.toISOString(), label);
				});
				
				$('#paging').simplePagination({
					items_per_page: 10,
					number_of_visible_page_numbers: 10 // Treated as '9' (see below for explanation)
				});
			});
		</script>
        <!-- /editor -->

EOF;

    write($title, $body, $stylebody, $addcssjs);

?>