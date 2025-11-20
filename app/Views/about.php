<?= $this->extend('layouts/page_layout') ?>
<?= $this->section('content') ?>
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Mollitia modi unde cumque! Cum repellendus eveniet, illum id doloribus, quibusdam tenetur debitis est libero quasi assumenda voluptates aliquam tempore. Porro, asperiores.</p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
Ubah Kode app/Views/contact.php menjadi seperti ini:
<?= $this->extend('layouts/page_layout') ?>
<?= $this->section('content') ?>
<div class="container">
    <div class="row">
        <div class="col-md-6">
            <h3 class="h3">Hello <?= $name ?>!</h3>
            <p>Silakan hubungi kami melalui form berikut</p>
            <form action="" class="form">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control">
                </div>
                <div class="form-group">
                    <label for="email">Message</label>
                    <textarea name="message" class="form-control" id="" cols="30" rows="10"></textarea>
                </div>
                <div class="form-group">
                    <input type="submit" value="Kirim" class="btn btn-primary w-100">
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
