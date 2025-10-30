function reset(url) {
    if (confirm("Reset login?")) {
      document.location = url;
    }
}
function level(url) {
    if (confirm("Ganti hak akses?")) {
      document.location = url;
    }
}
$(function(){
	$("#tabel").DataTable();
});
$(document).on('click', '[data-toggle="lightbox"]', function(event) {
	event.preventDefault();
	$(this).ekkoLightbox();
});