  </div><!-- /admin-body -->
</div><!-- /admin-main -->
</div><!-- /admin-wrapper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const BASE_URL="<?=BASE_URL?>";
function confirmDelete(u){if(confirm('Delete this item? This cannot be undone.'))window.location.href=u;}
function previewImg(inp,id){if(inp.files&&inp.files[0]){const r=new FileReader();r.onload=e=>document.getElementById(id||'imgPrev').src=e.target.result;r.readAsDataURL(inp.files[0]);}}
</script>
</body></html>
