<?= $this->extend('layout_admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
	<div>
		<h1 class="h4 mb-1">Dashboard</h1>
		<div class="text-muted">Ringkasan singkat aktivitas toko</div>
	</div>
</div>

<div class="row g-3 mb-4">
	<div class="col-md-3">
		<div class="admin-card">
			<div class="card-label">Total Produk</div>
			<div class="h4 mt-2 mb-0"><?= esc($totalProduk) ?></div>
			<div class="text-muted small">+6% dari minggu lalu</div>
		</div>
	</div>
	<div class="col-md-3">
		<div class="admin-card">
			<div class="card-label">Transaksi</div>
			<div class="h4 mt-2 mb-0">128</div>
			<div class="text-muted small">7 hari terakhir</div>
		</div>
	</div>
	<div class="col-md-3">
		<div class="admin-card">
			<div class="card-label">Stok Menipis</div>
			<div class="h4 mt-2 mb-0">5</div>
			<div class="text-muted small">Perlu restok minggu ini</div>
		</div>
	</div>
	<div class="col-md-3">
		<div class="admin-card">
			<div class="card-label">Kategori Aktif</div>
			<div class="h4 mt-2 mb-0">4</div>
			<div class="text-muted small">Stabil bulan ini</div>
		</div>
	</div>
</div>

<div class="row g-3">
	<div class="col-lg-8">
		<div class="admin-card" style="min-height: 260px;">
			<div class="d-flex justify-content-between align-items-center mb-3">
				<div class="fw-semibold">Ringkasan Penjualan</div>
				<span class="text-muted small">12 bulan terakhir</span>
			</div>
			<div class="bg-light rounded p-3" style="height: 180px;">
				<div class="d-flex align-items-end gap-2" style="height: 120px;">
					<div class="bg-primary" style="width: 10%; height: 35%; border-radius: 6px;"></div>
					<div class="bg-primary" style="width: 10%; height: 55%; border-radius: 6px;"></div>
					<div class="bg-primary" style="width: 10%; height: 40%; border-radius: 6px;"></div>
					<div class="bg-primary" style="width: 10%; height: 70%; border-radius: 6px;"></div>
					<div class="bg-primary" style="width: 10%; height: 50%; border-radius: 6px;"></div>
					<div class="bg-primary" style="width: 10%; height: 80%; border-radius: 6px;"></div>
					<div class="bg-primary" style="width: 10%; height: 60%; border-radius: 6px;"></div>
					<div class="bg-primary" style="width: 10%; height: 95%; border-radius: 6px;"></div>
					<div class="bg-primary" style="width: 10%; height: 75%; border-radius: 6px;"></div>
					<div class="bg-primary" style="width: 10%; height: 90%; border-radius: 6px;"></div>
				</div>
				<div class="d-flex justify-content-between text-muted small mt-2">
					<span>Jan</span><span>Mar</span><span>Mei</span><span>Jul</span><span>Sep</span><span>Nov</span>
				</div>
			</div>
		</div>
	</div>
	<div class="col-lg-4">
		<div class="admin-card" style="min-height: 260px;">
			<div class="d-flex justify-content-between align-items-center mb-3">
				<div class="fw-semibold">Sumber Trafik</div>
				<span class="text-muted small">Ringkas</span>
			</div>
			<div class="bg-light rounded p-3" style="height: 180px;">
				<div class="d-flex align-items-center justify-content-center" style="height: 110px;">
					<div class="rounded-circle border border-3" style="width: 92px; height: 92px; border-color: #3b82f6; position: relative;">
						<div class="rounded-circle border border-3" style="width: 62px; height: 62px; border-color: #10b981; position: absolute; top: 12px; left: 12px;"></div>
						<div class="rounded-circle border border-3" style="width: 36px; height: 36px; border-color: #f59e0b; position: absolute; top: 28px; left: 28px;"></div>
					</div>
				</div>
				<div class="d-flex justify-content-between text-muted small">
					<span>Direct 52%</span>
					<span>Social 32%</span>
					<span>Referral 16%</span>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="row g-3 mt-1">
	<div class="col-lg-5">
		<div class="admin-card">
			<div class="fw-semibold mb-3">Target Bulanan</div>
			<div class="d-flex justify-content-between text-muted small">
				<span>Target</span>
				<span>Rp. 120.000.000</span>
			</div>
			<div class="progress my-2" style="height: 8px;">
				<div class="progress-bar" style="width: 68%;"></div>
			</div>
			<div class="d-flex justify-content-between text-muted small">
				<span>Tercapai</span>
				<span>68%</span>
			</div>

			<div class="d-flex justify-content-between text-muted small mt-3">
				<span>Konversi</span>
				<span>2.4%</span>
			</div>
			<div class="progress my-2" style="height: 8px;">
				<div class="progress-bar bg-success" style="width: 42%;"></div>
			</div>
			<div class="d-flex justify-content-between text-muted small">
				<span>Stabil</span>
				<span>42%</span>
			</div>
		</div>
	</div>
	<div class="col-lg-7">
		<div class="admin-card">
			<div class="fw-semibold mb-3">Aktivitas Terbaru</div>
			<div class="table-responsive">
				<table class="table table-sm align-middle mb-0">
					<thead>
						<tr>
							<th>Produk</th>
							<th>Status</th>
							<th class="text-end">Nilai</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>iPhone 13 Pro</td>
							<td><span class="badge bg-light text-dark">Selesai</span></td>
							<td class="text-end">Rp. 12.000.000</td>
						</tr>
						<tr>
							<td>Samsung Z Flip</td>
							<td><span class="badge bg-light text-dark">Diproses</span></td>
							<td class="text-end">Rp. 9.500.000</td>
						</tr>
						<tr>
							<td>Xiaomi Note 11</td>
							<td><span class="badge bg-light text-dark">Menunggu</span></td>
							<td class="text-end">Rp. 3.200.000</td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<?= $this->endSection() ?>
