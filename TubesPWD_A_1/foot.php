<?php


if (!function_exists("halaman")) {
    http_response_code(403);
    exit;
}
?>
            <div class="kaki-lembar">
                <span class="kiri">
                    <img src="<?php echo e(aset("images/logo-uajy-horizontal-stack.png")); ?>"
                         alt="Universitas Atma Jaya Yogyakarta" width="96" height="19" />
                    &nbsp; SIGAP &middot; <?php echo e(APP_PENGELOLA); ?>
                </span>
                <span class="kanan">Semester Ganjil 2026/2027</span>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript" src="<?php echo e(aset("js/jquery-3.7.1.min.js")); ?>"></script>
<script type="text/javascript" src="<?php echo e(aset("js/umum.js")); ?>"></script>
<script type="text/javascript" src="<?php echo e(aset("js/" . $halaman_ini . ".js")); ?>"></script>
</body>
</html>
