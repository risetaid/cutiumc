<?php
    include('includes/system.php');
    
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
    $search_jenis = isset($_POST['search_jenis']) ? $_POST['search_jenis'] : '';
	$submit = isset($_POST['submit']) ? $_POST['submit'] : '';
	$approval = '';
	if($id)
	{
		$date = date("Y-m-d");
		$nip = $_SESSION['NIP'];
		$issapprove = $submit == 'OK' ? 1 : 2;
		$q = "UPDATE izin SET isapprove=$issapprove, tglapprove='$date', approvedby='$nip' where id='$id' ";
		$p = mysqli_query($con,$q);
		
		$x = mysqli_query($con,"select * from izin inner join employee ON izin.NIP = employee.NIP where id='$id' " );
		if(mysqli_num_rows($x) == 1){
			$data = mysqli_fetch_array($x);
			$nama = $data['namalengkap'];
		}
		$approval = "Anda telah ".($issapprove == 1 ? 'menyetujui' : 'menolak')." izin/cuti dari ".$nama;
	}
	
	$listperiode = '<select name="search_periode">';
	$query = "SELECT * FROM periode ORDER BY id DESC";
	$result = mysqli_query($con, $query);
	while ($data = mysqli_fetch_array($result)) {
		$listperiode .= "<option value='".$data['awal']."|".$data['akhir']."'>".$data['awal']." - ".$data['akhir']."</option>";
	}
	$listperiode .= '</select>';
	
	$listjenis = '<select name="search_jenis">
		<option value="1,2,3,4,5,6">all</option>
		<option value="1,2,3">izin</option>
		<option value="4,5">cuti</option>
	</select>';
	
	$arr_where = array();
	$arr_where[] = "isapprove<3";
	if($search_nip)
	{
		$arr_where[] = "employee.nip = '$search_nip'";
	}
	if($search_nama)
	{
		$arr_where[] = "employee.namalengkap LIKE '%$search_nama%'";
	}
	if($search_periode)
	{
		list($periode_awal, $periode_akhir) = explode('|', $search_periode);
		$arr_where[] = "(izin.tanggalizin >= '$periode_awal' AND izin.tanggalizin <= '$periode_akhir')";
	}
	if($search_jenis)
	{
		$arr_where[] = "izin.jenis IN ($search_jenis)";
	}
	
	$where = implode(" AND ", $arr_where);
	$where = $where ? 'WHERE ' . $where : $where;
	
	$content = '';
	$q = "SELECT * FROM izin INNER JOIN employee 
	ON izin.nip = employee.nip $where ORDER BY id DESC";
	$query = mysqli_query($con,$q);
	
	//echo $q;
	
	//echo "SELECT * FROM izin INNER JOIN employee ON izin.nip = employee.nip $where";
 
	$no = 1;
	while ($data = mysqli_fetch_array($query)) {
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
		
		$actallow = true;
		if($data['cuti'] == 1)
		{
		//	$actallow = get_allow_cuti($con, $gperiode_awal, $gperiode_akhir, $data['nip'], $data['waktuijin']);
		}
		
		$content .= '<tr>
			<td>'.$no.'</td>
			<td width ="50px">'.$data['nip'].'</td>
			<td width ="70px">'.$data['namalengkap'].'</td>
			<td width ="50px">'.date_format($date,'d-m-Y').'<br />'.$jamawal.' - '.$jamakhir.'</td>
			<td width ="120px">'.$jenis.'</td>
			<td width ="100px">'.$data['keterangan'].'<br />'.($data['linksurattugas'] ? '<hr /><a href="upload/'.$data['linksurattugas'].'" target="_blank"><img src="upload/'.$data['linksurattugas'].'" width="150" /></a>' : '').'</td>
			<td width ="100px">'.($data['isapprove'] == 0 ? '<span>waiting</span>' : ($data['isapprove'] == 1 ? '<span class="text-success">approved</span>' : '<span class="text-danger">disapproved</span>')).'</td>
			<td width ="100px">'.$data['approvedby'].'</td>
			<td>									
			<form method="POST" action="history.php">
				<input type="hidden" name="id" value="'.$data['id'].'">
				'.(($data['isapprove'] == 0 || $data['isapprove'] == 2) && $actallow ? '<input type="submit" name="submit" class="btn btn-info" style="weight:3em; height:2.5em" value="OK">' : '').
				($data['isapprove'] == 0 || $data['isapprove'] == 1 ? '<input type="submit" name="submit" class="btn btn-danger" style="weight:3em; height:2.5em" value="X">' : '').'
				<!--<a type="submit" class="btn btn-danger" href="#" onclick="return confirm(\'Anda Tidak Menyetujui Ijin\')">
				<span class="glyphicon glyphicon-remove" aria-hidden="true"></span>
				</a>	-->									
			</td>
			</form>
		</tr>';
		$no++;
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
					<div class="row">
						<div class="col-md-12 col-sm-12 col-xs-12">
							<form method="POST" action="history.php">
								Nama : <input type="text" name="search_nama" value="$search_nama" />
								NIP : <input type="text" name="search_nip" value="$search_nip" />
								Periode : $listperiode
								Jenis : $listjenis
								<input class="btn btn-primary" type="submit" name="search" value="Search" />
							</form>
						</div>
					</div>
					<div class="clearfix"></div><br />
                    <div class="row">
                        <div class="clearfix"></div>
						<div class="clearfix"></div>

                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="x_panel">
                                <div class="x_content" id="paging">
                                    <table class="table table-striped responsive-utilities jambo_table bulk_action">
                                        <thead>
                                            <tr class="headings">
                                                <th class="column-title">No. </th>
                                                <th class="column-title" width="100px">NIP </th>
                                                <th class="column-title" width="150px">Nama </th>
                                                
                                                <th class="column-title" width="120px">Tanggal </th>
												<th class="column-title" width="120px">Jenis </th>
                                                <th class="column-title" width="250px">Keterangan </th>
                                                <th class="column-title" width="100px">Status </th>
                                                <th class="column-title" width="100px">By </th>
                                                <th class="column-title no-link last" width="120px"><span class="nobr">Aksi</span>
                                                </th>
                                                <th class="bulk-actions" colspan="7">
                                                    <a class="antoo" style="color:#fff; font-weight:500;">Bulk Actions ( <span class="action-cnt"> </span> ) <i class="fa fa-chevron-down"></i></a>
												</th>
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