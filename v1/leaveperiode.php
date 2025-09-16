<?php
    include('includes/system.php');
    
    $act = isset($_GET['act']) ? $_GET['act'] : '';
    $id = isset($_REQUEST['id']) ? $_REQUEST['id'] : '';
    $submit = isset($_POST['submit']) ? $_POST['submit'] : '';
    
    if($submit == 'Save') //save periode cuti by id
    {
        foreach($_POST as $k => $v)
        {
            $$k = $v;
        }
        
        if(!$id) //new periode
        {
            $result = mysqli_query($con,"INSERT INTO periode(`keterangan`, `awal`, `akhir`) values('$keterangan', '$awal', '$akhir')");
        }
        else //edited periode
        {
            $result = mysqli_query($con,"UPDATE periode SET `keterangan` = '$keterangan', `awal` = '$awal', `akhir` = '$akhir' WHERE `id` = $id");
        }
        header('Location: leaveperiode.php');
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
    
    $listperiode = '';
    
    $result = mysqli_query($con,"SELECT * FROM periode ORDER BY id DESC");
    if(mysqli_num_rows($result) > 0){
        while($value = mysqli_fetch_assoc($result))
        {
            $listperiode .= '<tr>
                                <td>'.$value['id'].'</td>
                                <td>'.$value['keterangan'].'</td>
                                <td>'.date('d/m/Y', strtotime($value['awal'])).'</td>
                                <td>'.date('d/m/Y', strtotime($value['akhir'])).'</td>
                                <td><a href="?act=edit&id='.$value['id'].'">Edit</a></td>
                            </tr>';
        }
    }
    
    $keterangan = $awal = $akhir = '';
    
    if($act == 'edit') //edit periode cuti by id
    {
        $result = mysqli_query($con,"SELECT * FROM periode WHERE id = $id");
        if(mysqli_num_rows($result) > 0){
            $value = mysqli_fetch_array($result);
            foreach($value as $k => $v)
            {
                $$k = $v;
            }
        }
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
            $topmenu
            <!-- page content -->
            <div class="right_col" role="main">
                <br />
                <!-- tanggal -->
                <div class="col-md-12 col-sm-3 col-xs-12">
                    <div class="ln_solid"></div>
                </div>
                <!-- list periode cuti -->
                <div class="col-md-6 col-sm-12 col-xs-12">
                    <h2>Set Periode Cuti</h2>
                    <table class="display">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Keterangan</th>
                                <th>Awal</th>
                                <th>Akhir</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            $listperiode
                        </tbody>
                    </table>
                </div>
                <!-- form set periode cuti -->
                <form method="post" action="leaveperiode.php">
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        
                        <h2>Add/Edit</h2>
                        <div class="x_panel">
                            <div class="x_content">
                                <br />
                                
                                <div class="form-group">
                                    <label>Keterangan</label>
                                    <input type="text" class="form-control" name="keterangan" value="$keterangan">
                                </div>	
                                <div class="form-group">				
                                    <label>Periode Awal</label>
                                    <input type="text" class="form-control" name="awal" value="$awal" id="periodeawal">                       
                                </div>
                                <div class="form-group">				
                                    <label>Periode Akhir</label>
                                    <input type="text" class="form-control" name="akhir" value="$akhir" id="periodeakhir">                       
                                </div>
                                <input type="hidden" name="id" value="$id">                       
                                <div class="form-group">
                                    <input type="submit" name="submit" value="Save">
                                </div>
                            </div>
                        </div>	
                    </div>
                </form>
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
                $('#periodeawal').daterangepicker({
                    singleDatePicker: true,
                    calender_style: "picker_4",
                    format: 'YYYY-MM-DD'
                }, function (start, end, label) {
                    console.log(start.toISOString(), end.toISOString(), label);
                });
                $('#periodeakhir').daterangepicker({
                    singleDatePicker: true,
                    calender_style: "picker_4",
                    format: 'YYYY-MM-DD'
                }, function (start, end, label) {
                    console.log(start.toISOString(), end.toISOString(), label);
                });
            });
        </script>
        <!-- /editor -->
EOF;

    write($title, $body, $stylebody, $addcssjs);

?>