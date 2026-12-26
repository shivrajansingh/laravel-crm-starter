</div>
<!-- ============================================================== -->
<!-- End Container fluid  -->
<!-- ============================================================== -->
<!-- ============================================================== -->
 <!-- footer -->
            <!-- ============================================================== -->
            <footer class="footer text-center">
                All Rights Reserved by {{ config('app.name', 'Laravel CRM Starter') }}
            </footer>
            <!-- ============================================================== -->
            <!-- End footer -->
            <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- customizer Panel -->
    <!-- ============================================================== -->
    <aside class="customizer">
        <a href="javascript:void(0)" class="service-panel-toggle">
            <i class="fa fa-spin fa-cog"></i>
        </a>
        <div class="customizer-body">
            <ul class="nav customizer-tab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab
                                   " aria-controls="pills-home" aria-selected="true">
                        <i class="mdi mdi-wrench font-20"></i>
                    </a>
                </li>
            <!--     <li class="nav-item">
                    <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#chat" role="tab
                                   " aria-controls="chat" aria-selected="false">
                        <i class="mdi mdi-message-reply font-20"></i>
                    </a>
                </li> -->
                <li class="nav-item">
                    <a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pills-contact" role="tab
                                   " aria-controls="pills-contact" aria-selected="false">
                        <i class="mdi mdi-star-circle font-20"></i>
                    </a>
                </li>
            </ul>
            <div class="tab-content" id="pills-tabContent">
              <!-- Tab 1 -->
                @include('template.adminbite.layout_setting')
                <!-- End Tab 1 -->
                <!-- Tab 2 -->
                {{-- @include('template.adminbite.chat') --}}
                <!-- End Tab 2 -->
                <!-- Tab 3 -->
                @include('template.adminbite.logs')
                <!-- End Tab 3 -->
            </div>
        </div>
    </aside>
    <div class="chat-windows"></div>
    <img id="loading" style="position:fixed;top:40%;left:45%;z-index: 999999999;">
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <!-- <script type="text/javascript" src="{{url('/js')}}/DateTimePicker.min.js"></script>
    <div id="dateBox"></div>
<script>
$(document).ready(function(){
$("#dateBox").DateTimePicker(); 
});
</script> -->
    <!-- Bootstrap tether Core JavaScript -->
    <script src="{{url('/adminbite')}}/assets/libs/popper.js/dist/umd/popper.min.js"></script>
    <script src="{{url('/adminbite')}}/assets/libs/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- apps -->
    <script src="{{url('/adminbite')}}/dist/js/app.min.js"></script>
    <script src="{{url('/adminbite')}}/dist/js/app.init.js"></script>
    <script src="{{url('/adminbite')}}/dist/js/app-style-switcher.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="{{url('/adminbite')}}/assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js"></script>
    <script src="{{url('/adminbite')}}/assets/extra-libs/sparkline/sparkline.js"></script>
    <!--Wave Effects -->
    <script src="{{url('/adminbite')}}/dist/js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="{{url('/adminbite')}}/dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="{{url('/adminbite')}}/dist/js/custom.min.js"></script>
    <!--This page JavaScript -->
    <!--chartis chart-->
    <script src="{{url('/adminbite')}}/assets/libs/chartist/dist/chartist.min.js"></script>
    <script src="{{url('/adminbite')}}/assets/libs/chartist-plugin-tooltips/dist/chartist-plugin-tooltip.min.js"></script>
    <!--c3 charts -->
    <script src="{{url('/adminbite')}}/assets/extra-libs/c3/d3.min.js"></script>
    <script src="{{url('/adminbite')}}/assets/extra-libs/c3/c3.min.js"></script>
    <!--chartjs -->
    <script src="{{url('/adminbite')}}/assets/libs/raphael/raphael.min.js"></script>
    <script src="{{url('/adminbite')}}/assets/libs/morris.js/morris.min.js"></script>

    <script src="{{url('/adminbite')}}/dist/js/pages/dashboards/dashboard1.js"></script>
    <script src="{{url('/')}}/js/jquery-confirm.js"></script>
    <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"> </script>
    <script src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.print.min.js"></script>
    <script src="{{url('/plugin/chosen')}}/chosen.jquery.min.js"></script>
    <script>
$(".chosen-select").chosen({
  no_results_text: "Oops, nothing found!"
})
</script>
    @yield('footer_scripts')
    <script>
  $( function() {
    $( ".datepicker" ).datepicker({
      changeMonth: true,
      changeYear: true,
     dateFormat :  'yy-mm-dd' 
    });
  } );
  </script>
  <script>  
    $( document ).ajaxStart(function() {
  var path="{{url('/')}}/images/loding.gif";
  $('#loading').attr("src", path);
  $('#loading').css("background-size", "cover");
  $('#loading').fadeIn(250);
});
$( document ).ajaxStop(function() {    
    $('#loading').fadeOut();
});
</script>
</body>

</html>