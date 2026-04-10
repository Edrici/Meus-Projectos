<div class="ttr-overlay"></div>

<!-- External JavaScripts -->
<script src="assets1/js/jquery.min.js"></script>
<script src="assets1/vendors/bootstrap/js/popper.min.js"></script>
<script src="assets1/vendors/bootstrap/js/bootstrap.min.js"></script>
<script src="assets1/vendors/bootstrap-select/bootstrap-select.min.js"></script>
<script src="assets1/vendors/bootstrap-touchspin/jquery.bootstrap-touchspin.js"></script>
<script src="assets1/vendors/magnific-popup/magnific-popup.js"></script>
<script src="assets1/vendors/counter/waypoints-min.js"></script>
<script src="assets1/vendors/counter/counterup.min.js"></script>
<script src="assets1/vendors/imagesloaded/imagesloaded.js"></script>
<script src="assets1/vendors/masonry/masonry.js"></script>
<script src="assets1/vendors/masonry/filter.js"></script>
<script src="assets1/vendors/owl-carousel/owl.carousel.js"></script>
<script src='assets1/vendors/scroll/scrollbar.min.js'></script>
<script src="assets1/js/functions.js"></script>
<script src="assets1/vendors/chart/chart.min.js"></script>
<script src="assets1/js/admin.js"></script>
<script src='assets1/vendors/switcher/switcher.js'></script>
<script src='assets1/js/sweetalert2.all.min.js'></script>


<script src='../assets/js/dataTables.js'></script>
<script src='../assets/js/dataTables.bootstrap4.js'></script>
<script src='../assets/js/dataTables.responsive.js'></script>
<script src='../assets/js/responsive.bootstrap4.js'></script>

<script>
    
window.onload = function () {
    const loader = document.getElementById('ftco-loader');
    if (loader) {
        loader.classList.add('hide');
    }
};

</script>

    <style>
       #ftco-loader {
    position: fixed;
    inset: 0;
    z-index: 99999;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 1;
    visibility: visible;
    transition: opacity .35s ease, visibility .35s ease;
}

#ftco-loader.hide {
    opacity: 0;
    visibility: hidden;
}

#ftco-loader.fullscreen {
    width: 100vw;
    height: 100vh;
}

.circular {
    animation: rotate 2s linear infinite;
}

.path {
    stroke-dasharray: 150,200;
    stroke-dashoffset: -10;
    animation: dash 1.5s ease-in-out infinite;
}

@keyframes rotate {
    100% { transform: rotate(360deg); }
}

@keyframes dash {
    0% { stroke-dasharray: 1,200; stroke-dashoffset: 0; }
    50% { stroke-dasharray: 90,200; stroke-dashoffset: -35; }
    100% { stroke-dasharray: 90,200; stroke-dashoffset: -125; }
}
</style>
</body>

<!-- Mirrored from educhamp.themetrades.com/demo/admin/courses.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 22 Feb 2019 13:11:35 GMT -->
</html>