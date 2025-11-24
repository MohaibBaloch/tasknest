<style>
    .loading-screen { position:fixed; top:0; left:0; width:100%; height:100%; background:#f5f6fa; display:flex; justify-content:center; align-items:center; z-index:9999; flex-direction:column; }

</style>

<!-- Loading Screen -->
<div class="loading-screen" id="loadingScreen">
    <div class="spinner-border text-primary" role="status" style="width:60px;height:60px;">
        <span class="visually-hidden">Loading...</span>
    </div>
    <div class="mt-3">Loading</div>
</div>


<script>

document.addEventListener("DOMContentLoaded", function(){
    const loading = document.getElementById('loadingScreen');
    const walkthrough = document.getElementById('walkthroughOverlay');
    const walkthroughBtn = document.getElementById('walkthroughDoneBtn');

    // Simulate full page load
    setTimeout(()=>{ loading.style.display='none'; }, 100);

</script>
