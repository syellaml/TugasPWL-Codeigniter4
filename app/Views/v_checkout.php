<?php 
// Solusi Intelephense: Berikan nilai default jika controller tidak mengirimkannya
$total = $total ?? 0; 
?>

<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title">Detail Pesanan</h5>
                <?= form_open('buy', 'class="row g-3"') ?>

                <?= form_hidden('username', session()->get('username')) ?>

                <div class="col-12">
                    <?= form_label('Nama', 'nama', ['class' => 'form-label']) ?>
                    <?= form_input([
                        'name'     => 'nama',
                        'id'       => 'nama',
                        'class'    => 'form-control',
                        'value'    => session()->get('username'),
                        'readonly' => true
                    ]) ?>
                </div>

        <div class="col-12">
            <?= form_label('Alamat', 'alamat', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'  => 'alamat',
                'id'    => 'alamat',
                'class' => 'form-control bg-light'
            ]) ?>
        </div>

        <div class="col-12">
            <?= form_label('Kelurahan', 'kelurahan', ['class' => 'form-label']) ?>
            <?= form_dropdown('kelurahan', [], '', ['id' => 'kelurahan', 'class' => 'form-select']) ?>
        </div>

        <div class="col-12">
            <?= form_label('Layanan', 'layanan', ['class' => 'form-label']) ?>
            <?= form_dropdown('layanan', [], '', ['id' => 'layanan', 'class' => 'form-select']) ?>
        </div>

        <div class="col-12">
            <?= form_label('Ongkir', 'ongkir', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'     => 'ongkir',
                'id'       => 'ongkir',
                'class'    => 'form-control',
                'readonly' => true
            ]) ?>
        </div>

        <!-- KODE VOUCHER INPUT -->
        <div class="col-12">
            <?= form_label('Kode Voucher', 'voucher_code', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'        => 'voucher_code',
                'id'          => 'voucher_code',
                'class'       => 'form-control',
                'placeholder' => 'Contoh: FLASH10, FLASH15, MEMBER20'
            ]) ?>
            <small class="form-text text-muted">Kode voucher tersedia: FLASH10, FLASH15, MEMBER20</small>
        </div>

        <div class="col-12 text-end">
            <?= form_submit(
                'submit',
                'Buat Pesanan',
                ['class' => 'btn btn-primary']
            ) ?>
        </div>

        <?= form_close() ?>
            </div>
        </div>
    </div>

    <!-- TABEL PESANAN & PERHITUNGAN -->
    <div class="col-md-6">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title">Ringkasan Pesanan</h5>

                <table class="table">
            <thead>
                <tr>
                    <th scope="col">Nama</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Jumlah</th>
                    <th scope="col">Sub Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($items)) :
                    foreach ($items as $index => $item) :
                ?>
                        <tr>
                            <td><?= $item['name'] ?></td>
                            <td><?= 'IDR '.number_format($item['price'], 0, ',', '.') ?></td>
                            <td><?= $item['qty'] ?></td>
                            <td><?= 'IDR '.number_format($item['price'] * $item['qty'], 0, ',', '.') ?></td>
                        </tr>
                <?php
                    endforeach;
                endif;
                ?>

                <tr class="table-light">
                    <td colspan="2"></td>
                    <td class="text-end"><strong>Subtotal</strong></td>
                    <td class="text-end"><strong><span id="subtotal"><?= 'IDR '.number_format($total, 0, ',', '.') ?></span></strong></td>
                </tr>

                <!-- DISKON VOUCHER -->
                <tr>
                    <td colspan="2"></td>
                    <td class="text-end"><span id="diskon-label" style="color: red;">Diskon Voucher</span></td>
                    <td class="text-end"><span id="diskon-voucher" style="color: red;">IDR 0</span></td>
                </tr>

                <!-- PPN -->
                <tr>
                    <td colspan="2"></td>
                    <td class="text-end">PPN (11%)</td>
                    <td class="text-end"><span id="ppn">IDR 0</span></td>
                </tr>

                <!-- BIAYA ADMIN -->
                <tr>
                    <td colspan="2"></td>
                    <td class="text-end">Biaya Admin</td>
                    <td class="text-end"><span id="biaya-admin">IDR 0</span></td>
                </tr>

                <!-- SUBTOTAL SETELAH PPN + ADMIN - VOUCHER (BELUM ONGKIR) -->
                <tr class="table-light">
                    <td colspan="2"></td>
                    <td class="text-end"><strong style="color: green;">Subtotal (+PPN+Admin-Voucher)</strong></td>
                    <td class="text-end"><strong><span id="subtotal-after" style="color: green;">IDR 0</span></strong></td>
                </tr>

                <!-- ONGKIR -->
                <tr>
                    <td colspan="2"></td>
                    <td class="text-end">Ongkir</td>
                    <td class="text-end"><span id="display-ongkir">IDR 0</span></td>
                </tr>

                <tr class="table-light">
                    <td colspan="2"></td>
                    <td class="text-end"><strong>Grand Total (incl. Ongkir)</strong></td>
                    <td class="text-end"><strong><span id="total"><?= 'IDR '.number_format($total, 0, ',', '.') ?></span></strong></td>
                </tr>

            </tbody>
        </table>

            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script>
$(document).ready(function() {
    const subtotal = <?= (float) $total ?>;
    const validVouchers = <?= json_encode($vouchers ?? []) ?>;
    const baseUrl = '<?= base_url() ?>';

    function formatIDR(value) {
        return value.toLocaleString('id-ID', {
            style: 'currency',
            currency: 'IDR',
            currencyDisplay: 'code',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        });
    }

    function hitungPPN(total) {
        return total * 0.11;
    }

    function hitungBiayaAdmin(total) {
        if (total <= 20000000) {
            return total * 0.006;
        } else if (total <= 40000000) {
            return total * 0.008;
        }
        return total * 0.010;
    }

    function hitungDiskonVoucher(total, voucherCode) {
        const code = (voucherCode || '').toUpperCase().trim();
        if (validVouchers[code]) {
            return total * validVouchers[code];
        }
        return 0;
    }

    function diskonLabel(total, voucherCode) {
        const code = (voucherCode || '').toUpperCase().trim();
        const diskon = hitungDiskonVoucher(total, voucherCode);
        if (diskon === 0 || !validVouchers[code]) {
            return 'IDR 0';
        }
        const percent = validVouchers[code] * 100;
        return `- ${formatIDR(diskon)} (${percent}%)`;
    }

    function getOngkir() {
        return parseFloat($('#ongkir').val()) || 0;
    }

    function hitungTotal() {
        const voucherCode = $('#voucher_code').val();
        const ongkir = getOngkir();
        const diskonVoucher = hitungDiskonVoucher(subtotal, voucherCode);
        const ppn = hitungPPN(subtotal);
        const biayaAdmin = hitungBiayaAdmin(subtotal);
        const subtotalAfter = subtotal - diskonVoucher + ppn + biayaAdmin;
        const total = subtotalAfter + ongkir;

        $('#subtotal').text(formatIDR(subtotal));
        $('#diskon-voucher').text(diskonLabel(subtotal, voucherCode));
        $('#ppn').text(formatIDR(ppn));
        $('#biaya-admin').text(formatIDR(biayaAdmin));
        $('#subtotal-after').text(formatIDR(subtotalAfter));
        $('#display-ongkir').text(formatIDR(ongkir));
        $('#total').text(formatIDR(total));
    }

    function renderLayananOptions(results) {
        const $layanan = $('#layanan');
        $layanan.empty().append('<option></option>');

        if (!results.length) {
            $layanan.append('<option value="">Tidak ada layanan tersedia</option>');
            return;
        }

        results.forEach(function(item) {
            const cost = parseFloat(item.cost) || 0;
            const etd = item.etd ? item.etd : '-';
            const text = `${item.description} (${item.service}) : estimasi ${etd}`;
            $layanan.append($('<option>', {
                value: cost,
                text: text
            }));
        });
    }

    function fetchCost(destinationId) {
        if (!destinationId) {
            return;
        }

        $.getJSON(`${baseUrl}/ajax/costs`, { destination: destinationId })
            .done(function(results) {
                renderLayananOptions(results);
                $('#layanan').val(null).trigger('change');
                $('#ongkir').val('');
                hitungTotal();
            })
            .fail(function() {
                renderLayananOptions([]);
                $('#ongkir').val('');
                hitungTotal();
            });
    }

    $('#kelurahan').select2({
        placeholder: 'Cari kelurahan...',
        allowClear: true,
        width: '100%',
        ajax: {
            url: `${baseUrl}/ajax/destinations`,
            dataType: 'json',
            delay: 250,
            data: function(params) {
                return { q: params.term };
            },
            processResults: function(data) {
                return { results: data.results || [] };
            }
        }
    });

    $('#layanan').select2({
        placeholder: 'Pilih layanan',
        allowClear: true,
        width: '100%'
    });

    $('#kelurahan').on('select2:select', function(event) {
        const destinationId = event.params.data.id;
        fetchCost(destinationId);
    });

    $('#layanan').on('change', function() {
        const ongkirValue = parseFloat($(this).val()) || 0;
        $('#ongkir').val(ongkirValue);
        hitungTotal();
    });

    $('#voucher_code').on('input', hitungTotal);
    hitungTotal();
});
</script>
<?= $this->endSection() ?>
