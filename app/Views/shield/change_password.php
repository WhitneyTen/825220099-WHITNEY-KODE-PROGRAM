<?= $this->extend(config('Auth')->views['layout']) ?>

<?= $this->section('title') ?>Ganti Password<?= $this->endSection() ?>

<?= $this->section('main') ?>
<div class="container d-flex justify-content-center p-5">
    <div class="card col-12 col-md-5 shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-3">Ganti Password</h5>
            <p class="text-muted mb-4">Anda harus mengganti password sebelum melanjutkan.</p>

            <?php if (session('errors')): ?>
                <div class="alert alert-danger">
                    <?php if (is_array(session('errors'))): ?>
                        <?php foreach (session('errors') as $error): ?>
                            <?= esc($error) ?><br>
                        <?php endforeach ?>
                    <?php else: ?>
                        <?= esc(session('errors')) ?>
                    <?php endif ?>
                </div>
            <?php endif ?>

            <form action="<?= base_url('change-password') ?>" method="post">
                <?= csrf_field() ?>

                <div class="form-floating mb-3">
                    <input type="password" class="form-control" id="password" name="password" required>
                    <label for="password">Password Baru</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="password" class="form-control" id="password_confirm" name="password_confirm" required>
                    <label for="password_confirm">Konfirmasi Password</label>
                </div>

                <button type="submit" class="btn btn-brand w-100">Ganti Password</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>