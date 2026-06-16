<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<?php helper('number'); ?>

<div class="row">
    <div class="col-lg-6">
        <?= form_open('buy', ['class' => 'row g-3']) ?>

        <?= form_hidden('username', session()->get('username')) ?>
        <?= form_hidden('total_harga', '', ['id' => 'total_harga']) ?>

        <div class="col-12">
            <?= form_label('Nama', 'nama', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'     => 'nama',
                'id'       => 'nama',
                'class'    => 'form-control',
                'value'    => session()->get('username'),
                'readonly' => true]) ?>
        </div>
        <div class="col-12">
            <?= form_label('Alamat', 'alamat', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'  => 'alamat',
                'id'    => 'alamat',
                'class' => 'form-control']) ?>
        </div>
        <div class="col-12">
            <?= form_label('Kelurahan', 'kelurahan', ['class' => 'form-label']) ?>
            <?= d($response) ?>
        </div>

        <div class="col-12">
            <?= form_label('Layanan', 'layanan', ['class' => 'form-label']) ?>
            <?= d($response2) ?>
        </div>
        <div class="col-12">
            <?= form_label('Ongkir', 'ongkir', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'     => 'ongkir',
                'id'       => 'ongkir',
                'class'    => 'form-control',
                'readonly' => true]) ?>
        </div>
        <div class="col-12">
            <?= form_submit('submit', 'Buat Pesanan', ['class' => 'btn btn-primary']) ?>
        </div>

        <?= form_close() ?>
    </div>

    <div class="col-lg-6">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Sub Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($items)) : foreach ($items as $item) : ?>
                <tr>
                    <td><?= $item['name'] ?></td>
                    <td><?= number_to_currency($item['price'], 'IDR') ?></td>
                    <td><?= $item['qty'] ?></td>
                    <td><?= number_to_currency($item['price'] * $item['qty'], 'IDR') ?></td>
                </tr>
                <?php endforeach; endif; ?>
                <tr>
                    <td colspan="2"></td>
                    <td>Subtotal</td>
                    <td><?= number_to_currency($total, 'IDR') ?></td>
                </tr>
                <tr>
                    <td colspan="2"></td>
                    <td><strong>Total</strong></td>
                    <td><strong><span id="total"><?= number_to_currency($total, 'IDR') ?></span></strong></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>