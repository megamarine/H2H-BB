<div class="card-box pd-20 height-100-p mb-30">
    <div class="row align-items-center">
        <div class="col-md-4">
            <img src="<?= base_url('assets/') ?>vendors/images/banner-img.png" alt="" />
        </div>
        <div class="col-md-8">
            <h4 class="font-20 weight-500 mb-10 text-capitalize">
                Welcome back
                <div class="weight-600 font-30 text-blue"><?= user()->FULLNAME ?>!</div>
            </h4>
            <p class="font-18 max-width-600">
                Custom Dashboard, On Progress By Request
            </p>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xl-8 mb-30">
        <div class="card-box height-100-p pd-20">
            <h2 class="h4 mb-20">Activity</h2>
            <div id="chart5"></div>
        </div>
    </div>
    <div class="col-xl-4 mb-30">
        <div class="card-box height-100-p pd-20">
            <h2 class="h4 mb-20">Lead Target</h2>
            <div id="chart6"></div>
        </div>
    </div>
</div>