<?php defined('BASEPATH') OR exit('No direct script access allowed');?>

<div class="clearfix"></div>

<footer class="main-footer">
    <div id="mycredit">
        <strong>
            Copyright &copy; <?php echo date('Y');?>
            Moch Alamsyah Bintang Herlambang
        </strong>
        All rights | Page rendered in <strong>{elapsed_time}</strong> seconds.
        <div class="pull-right">
            <span id="made_with"></span>
        </div>
    </div>
</footer>

<!-- ================= MODERN CONFIRM MODAL ================= -->
<div id="modernConfirm" class="modern-confirm">
    <div class="confirm-box">
        <h3>Konfirmasi Hapus</h3>
        <p id="confirmText">Apakah Anda yakin ingin menghapus data ini?</p>
        <div class="confirm-buttons">
            <button type="button" class="btn-cancel">Batal</button>
            <button type="button" class="btn-ok">Hapus</button>
        </div>
    </div>
</div>

<div id="logout"></div>

<!-- ================= SCRIPTS ================= -->

<!-- jQuery -->
<script src="<?php echo base_url();?>assets_style/assets/bower_components/jquery/dist/jquery.min.js"></script>

<!-- Bootstrap -->
<script src="<?php echo base_url();?>assets_style/assets/bower_components/bootstrap/dist/js/bootstrap.js"></script>

<!-- Summernote -->
<script src="<?php echo base_url();?>assets_style/assets/plugins/summernote/summernote-lite.js"></script>

<script>
$('#summernotehal').summernote({
    height: 150,
    tabsize: 1,
    direction: 'rtl',
    toolbar: [
        ['style', ['style']],
        ['font', ['bold', 'underline', 'clear']],
        ['fontname', ['fontname']],
        ['color', ['color']],
        ['para', ['ul', 'ol', 'paragraph']],
        ['view', ['fullscreen', 'help']],
        ['table', ['table']]
    ],
});
</script>

<!-- Select2 -->
<script src="<?php echo base_url();?>assets_style/assets/bower_components/select2/dist/js/select2.full.min.js"></script>

<script>
$(function() {
    $('.select2').select2();
});

/* Input filter */
(function($) {
    $.fn.inputFilter = function(inputFilter) {
        return this.on("input keydown keyup mousedown mouseup select contextmenu drop", function() {
            if (inputFilter(this.value)) {
                this.oldValue = this.value;
                this.oldSelectionStart = this.selectionStart;
                this.oldSelectionEnd = this.selectionEnd;
            } else if (this.hasOwnProperty("oldValue")) {
                this.value = this.oldValue;
                this.setSelectionRange(this.oldSelectionStart, this.oldSelectionEnd);
            }
        });
    };
}(jQuery));

$("#uintTextBox").inputFilter(function(value) { return /^\d*$/.test(value); });
$("#uintTextBox2").inputFilter(function(value) { return /^\d*$/.test(value); });
$("#uintTextBox3").inputFilter(function(value) { return /^\d*$/.test(value); });
</script>

<script>
var logingagal = function(){
    $("#notifikasi").fadeOut('slow');
};
setTimeout(logingagal, 4000);
</script>

<!-- ================= MODERN CONFIRM JS ================= -->
<script>
function modernConfirm(message, callback) {
    const modal = document.getElementById('modernConfirm');
    const text = document.getElementById('confirmText');
    const btnOk = modal.querySelector('.btn-ok');
    const btnCancel = modal.querySelector('.btn-cancel');

    text.innerText = message;
    modal.classList.add('active');

    btnOk.onclick = function() {
        modal.classList.remove('active');
        callback(true);
    };

    btnCancel.onclick = function() {
        modal.classList.remove('active');
        callback(false);
    };
}
</script>

<!-- Custom JS -->
<script src="<?php echo base_url();?>assets_style/assets/dist/js/custom.js"></script>

<!-- AdminLTE -->
<script src="<?php echo base_url();?>assets_style/assets/dist/js/adminlte.min.js"></script>
<script src="<?php echo base_url();?>assets_style/assets/dist/js/demo.js"></script>

<!-- PACE -->
<script src="<?php echo base_url();?>assets_style/assets/bower_components/PACE/pace.min.js"></script>

<!-- DataTables -->
<script src="<?php echo base_url();?>assets_style/assets/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url();?>assets_style/assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>

<!-- Datepicker -->
<script src="<?php echo base_url();?>assets_style/assets/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>

<!-- Timepicker -->
<script src="<?php echo base_url();?>assets_style/assets/plugins/timepicker/bootstrap-timepicker.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function(){

    document.querySelectorAll(".btn-delete").forEach(function(btn){

        btn.addEventListener("click", function(e){
            e.preventDefault();

            let url = this.getAttribute("data-url");

            modernConfirm("Anda yakin ingin menghapus data ini?", function(result){
                if(result){
                    window.location.href = url;
                }
            });

        });

    });

});
</script>

</body>
</html>