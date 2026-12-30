@include('layouts.header')

	<style>

		/* ===== Active users ===== */
		.au-card {
			--au-row-h: 52px;   /* height of one row */
			--au-visible: 6;    /* users shown before the scrollbar appears */
			border-radius: 10px;
			box-shadow: 0 2px 12px rgba(0, 0, 0, .08);
		}

		/* Header */
		.au-header {
			display: flex;
			justify-content: space-between;
			align-items: center;
			margin-bottom: 12px;
		}
		.au-title { margin: 0; font-size: 1.5rem; color: #1f2937; }

		/* Green circle count */
		.au-count {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			min-width: 28px;
			height: 28px;
			padding: 0 6px;
			border-radius: 50%;
			background: #22c55e;
			color: #fff;
			font-size: 13px;
			font-weight: 600;
			box-shadow: 0 0 0 4px rgba(34, 197, 94, .18);
		}

		/* Scrollable list (6 rows visible) */
		.au-list {
			max-height: calc(var(--au-row-h) * var(--au-visible));
			overflow-y: auto;
			overflow-x: hidden;
			padding-right: 4px;
			scrollbar-width: thin;
			scrollbar-color: #cbd5e1 transparent;
		}
		.au-list::-webkit-scrollbar { width: 5px; }
		.au-list::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }

		/* Row */
		.au-row {
			display: flex;
			align-items: center;
			height: var(--au-row-h);
			box-sizing: border-box;
			padding: 0 6px;
			border-radius: 8px;
			border-bottom: 1px solid #f1f5f9;
			transition: background .15s;
		}
		.au-row:hover { background: #f8fafc; }

		/* Avatar with online dot */
		.au-avatar {
			position: relative;
			flex: 0 0 auto;
			width: 34px;
			height: 34px;
			margin-right: 10px;
			border-radius: 50%;
			background: linear-gradient(135deg, #e0f2fe, #dbeafe);
			color: #2563eb;
			font-size: 12px;
			font-weight: 600;
			display: flex;
			align-items: center;
			justify-content: center;
		}
		.au-dot {
			position: absolute;
			right: -1px;
			bottom: -1px;
			width: 10px;
			height: 10px;
			border-radius: 50%;
			background: #22c55e;
			border: 2px solid #fff;
			animation: au-pulse 2s infinite;
		}
		@keyframes au-pulse {
			0%   { box-shadow: 0 0 0 0 rgba(34, 197, 94, .6); }
			70%  { box-shadow: 0 0 0 6px rgba(34, 197, 94, 0); }
			100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
		}

		/* Name + role stacked */
		.au-info {
			display: flex;
			flex-direction: column;
			min-width: 0;
			line-height: 1.25;
		}
		.au-name {
			font-size: 13px;
			font-weight: 600;
			color: #1f2937;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
		}
		.au-role {
			font-size: 11px;
			color: #64748b;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
		}

		.au-empty { padding: 14px 0; text-align: center; color: #94a3b8; font-size: 13px; }

		/* View all */
		.au-viewall {
			display: block;
			margin-top: 10px;
			padding-top: 10px;
			border-top: 1px solid #eef2f7;
			text-align: center;
			font-size: 12px;
			font-weight: 600;
			letter-spacing: .5px;
			text-transform: uppercase;
			color: #2563eb;
			text-decoration: none;
		}
		.au-viewall:hover { color: #1d4ed8; }
		/* ===== /Active users ===== */


		h3{
			margin-top: 7px;
			margin-bottom: 10px;
		}

		.icon-container {
			background-size: auto; /* Adjust the size of the icon to fit within the div */
			background-repeat: no-repeat; /* Ensure the icon doesn't repeat */
			background-position: right bottom; /* Align the icon to the center-right */
		}
		/* Initially hide the masked data */
		.masked-data {
			display: none;
		}

		/* When the switch is toggled ON, show the masked data and hide the actual data */
		.switch-off .actual-data {
			display: none;
		}

		.switch-off .masked-data {
			display: block;
		}
		.scrollable-div{
			height: 300px;
			overflow-y: auto;
			padding: 0px !important;
		}
		.scrollable-div2{
			height: 900px;
			overflow-y: auto;
			padding: 0px !important;
		}
		.sticky-tbl-header{
			position: sticky;
			top: 0;
			background-color: white;
		}
	</style>
	<body>
		@php
			// Safe defaults so the page still renders if the controller doesn't pass something
			$activeUserId = $activeUserId ?? null;
			$login_users  = $login_users ?? [];
			$coa          = $coa ?? [];
			$emply        = $emply ?? [];

			// Read a property from an object/array/null, 0 when missing
			$v = function ($obj, $key) {
				return data_get($obj, $key) ?? 0;
			};

			// One dashboard summary card. $values = [[amount, 'unit'], ...]
			$stat = function ($color, $icon, $title, array $values, $extra = '') {
				$h  = '<section class="card card-featured-left card-featured-' . e($color) . ' ' . e($extra) . '">';
				$h .= '<div class="card-body icon-container data-container" style="background-image: url(\'/assets/img/' . e($icon) . '\');">';
				$h .= '<h3 class="amount text-dark"><strong>' . e($title) . '</strong></h3>';
				foreach ($values as $pair) {
					$h .= '<h2 class="amount m-0 text-' . e($color) . ' actual-data"><strong data-value="' . e((string) $pair[0]) . '">0</strong>'
						. '<span class="title text-end text-dark h6"> ' . e($pair[1]) . '</span></h2>';
					$h .= '<h2 class="amount m-0 text-' . e($color) . ' masked-data"><strong>******</strong></h2>';
				}
				$h .= '<div class="summary-footer"><a class="text-primary text-uppercase" href="#">View Details</a></div>';
				$h .= '</div></section>';
				return $h;
			};

			// One table card whose <tbody id="..."> is filled by JavaScript
			$card = function ($id, $title, array $heads, $col = 'col-12 col-md-3', $scroll = 'scrollable-div', $flex = false) {
				$th = '';
				foreach ($heads as $head) {
					$th .= '<th>' . e($head) . '</th>';
				}
				return '<div class="' . e($col) . ' mb-3' . ($flex ? ' d-flex' : '') . '">'
					. '<section class="card' . ($flex ? ' flex-fill' : '') . '">'
					. '<header class="card-header"><div class="card-actions"><a href="#" class="card-action card-action-toggle" data-card-toggle></a></div>'
					. '<h2 class="card-title">' . e($title) . '</h2></header>'
					. '<div class="card-body ' . e($scroll) . '">'
					. '<table class="table table-responsive-md table-striped mb-0"><thead class="sticky-tbl-header"><tr>' . $th . '</tr></thead>'
					. '<tbody id="' . e($id) . '" class="table-body-scroll"></tbody></table>'
					. '</div></section></div>';
			};
		@endphp
		<section class="body">
			<div class="inner-wrapper">
				@include('layouts.leftmenu')
				<section role="main" class="content-body">
					@include('layouts.homepageheader')
					<!-- start: page -->
					<div class="row home-cust-pad">
						<div style="display: flex;justify-content: space-between;">
							<h2 class="text-dark"><strong id="currentDate"></strong></h2>
							@if(session('user_role')==1 || session('user_role')==2)
								<div class="form-check form-switch">
									<input class="form-check-input" type="checkbox" id="ShowDatatoggleSwitch" onchange="handleToggleSwitch(this)" style="margin-top:30px">
								</div>
							@endif
						</div>
						@if(session('user_role')==1 || session('user_role')==2)
							<div class="col-12 col-md-3 mb-2">
								<section class="card card-featured-left card-featured-primary">
									<div class="card-body icon-container data-container" style="background-image: url('/assets/img/cheque-icon.png');">
										<h3 class="amount text-dark"><strong>Post Dated Cheques</strong></h3>
										<h2 class="amount m-0 text-primary actual-data">
											<strong data-value="{{ $v($pdc ?? null, 'Total_Balance') }}">0</strong>
											<span class="title text-end text-dark h6"> PKR</span>
											/
											<strong data-value="{{ $v($bal_pdc ?? null, 'bal_pdc') }}">0</strong>
											<span class="title text-end text-dark h6"> PKR</span>
										</h2>
										<h2 class="amount m-0 text-primary masked-data"><strong>******</strong></h2>
										<div class="summary-footer">
											<a class="text-primary text-uppercase" href="#">View Details</a>
										</div>
									</div>
								</section>

								<div class="mt-3">
									{!! $stat('primary', 'rec-icon.png', 'Total Receivables', [[$v($receivables ?? null, 'total_balance'), 'PKR']]) !!}
								</div>
								<div class="mt-3">
									{!! $stat('primary', 'last-month-sale-icon.png', 'Last Month Sale', [
										[$v($last_month_sale ?? null, 'total_dr_amt'), 'PKR'],
										[$v($last_month_sale ?? null, 'total_weight'), 'M-Ton'],
									]) !!}
								</div>
							</div>

							<div class="col-12 col-md-3 mb-2">
								{!! $stat('danger', 'bank-icon.png', 'Bank', [[$v($banks ?? null, 'Total_Balance'), 'PKR']]) !!}
								<div class="mt-3">
									{!! $stat('danger', 'pay-icon.png', 'Total Payables', [[$v($payables ?? null, 'total_balance'), 'PKR']]) !!}
								</div>
								<div class="mt-3">
									{!! $stat('danger', 'last-month-pur-icon.png', 'Last Month Purchase', [
										[$v($last_month_purchase ?? null, 'total_cr_amt'), 'PKR'],
										[$v($last_month_purchase ?? null, 'total_weight'), 'M-Ton'],
									]) !!}
								</div>
							</div>

							<div class="col-12 col-md-2 mb-2">
								{!! $stat('success', 'cash-icon.png', 'Cash', [[$v($cash ?? null, 'Total_Balance'), 'PKR']]) !!}
								<div class="mt-3 mb-2">
									{!! $stat('success', 'long-term-loan-icon.png', 'Long Term Loan', [[$v($long_term_loan ?? null, 'total_balance'), 'PKR']]) !!}
								</div>
								<div class="mt-3">
									{{-- TODO: this card reads $long_term_loan (copied from the card above). Replace with the real "last month cash in" variable. --}}
									{!! $stat('success', 'cash-in-icon.png', 'Last Month Cash In', [[$v($long_term_loan ?? null, 'total_balance'), 'PKR']]) !!}
								</div>
							</div>

							<div class="col-12 col-md-2 mb-2">
								<div class="mb-2">
									{!! $stat('tertiary', 'fc-icon.png', 'Foreign Currency', [[$v($foreign ?? null, 'Total_Balance'), 'PKR']]) !!}
								</div>
								<div class="mt-3">
									{!! $stat('tertiary', 'short-term-loan-icon.png', 'Short Term Loan', [[$v($short_term_loan ?? null, 'total_balance'), 'PKR']]) !!}
								</div>
								<div class="mt-3">
									{{-- TODO: this card reads $short_term_loan (copied from the card above). Replace with the real "last month cash out" variable. --}}
									{!! $stat('tertiary', 'cash-out-icon.png', 'Last Month Cash Out', [[$v($short_term_loan ?? null, 'total_balance'), 'PKR']]) !!}
								</div>
							</div>

							<div class="col-12 col-md-2 mb-2">
								<section class="card card-featured-left card-featured-success au-card">
									<div class="card-body">
										<div id="active-users-box">
											@include('partials.active-users', ['login_users' => $login_users])
										</div>
										<a class="au-viewall" href="{{ route('all-users') }}">View All <i class="fas fa-arrow-right"></i></a>
									</div>
								</section>
							</div>

						@endif

						<!-- summaries ends here -->
						<div class="tabs mt-3">
							<ul class="nav nav-tabs">
								<li class="nav-item">
									<a class="nav-link nav-link-dashboard-tab" data-bs-target="#PENDING_INVOICES" href="#PENDING_INVOICES" data-bs-toggle="tab">Pending Invoices </a>
								</li>
								<li class="nav-item">
									<a class="nav-link nav-link-dashboard-tab" data-bs-target="#BILL_NOT_RECVD" href="#BILL_NOT_RECVD" data-bs-toggle="tab">Bill Not Received</a>
								</li>
								@if(session('user_role')==1 || session('user_role')==2)
								<li class="nav-item">
									<a class="nav-link nav-link-dashboard-tab" data-bs-target="#HR" href="#HR" data-bs-toggle="tab">HR</a>
								</li>
								<li class="nav-item">
									<a class="nav-link nav-link-dashboard-tab" data-bs-target="#IIL" href="#IIL" data-bs-toggle="tab">IIL</a>
								</li>
								<li class="nav-item">
									<a class="nav-link nav-link-dashboard-tab" data-bs-target="#GARDER" href="#GARDER" data-bs-toggle="tab">Girder</a>
								</li>
								<li class="nav-item">
									<a class="nav-link nav-link-dashboard-tab" data-bs-target="#ITEM_OF_MONTH" href="#ITEM_OF_MONTH" data-bs-toggle="tab">Item Of The Month</a>
								</li>
								<li class="nav-item">
									<a class="nav-link nav-link-dashboard-tab" data-bs-target="#ANNUAL" href="#ANNUAL" data-bs-toggle="tab">Annual</a>
								</li>
								@endif
								<li class="nav-item">
									<a class="nav-link nav-link-dashboard-tab" data-bs-target="#UV" href="#UV" data-bs-toggle="tab">Unadjusted Vouchers</a>
								</li>
								<li class="nav-item">
									<a class="nav-link nav-link-dashboard-tab" data-bs-target="#OVER_DUES" href="#OVER_DUES" data-bs-toggle="tab">Over Dues</a>
								</li>
								<li class="nav-item">
									<a class="nav-link nav-link-dashboard-tab" data-bs-target="#OVER_DAYS" href="#OVER_DAYS" data-bs-toggle="tab">Over Days</a>
								</li>
								<li class="nav-item">
									<a class="nav-link nav-link-dashboard-tab" data-bs-target="#PDC" href="#PDC" data-bs-toggle="tab">PDC</a>
								</li>
								<li class="nav-item">
									<a class="nav-link nav-link-dashboard-tab" data-bs-target="#PETTY_CASH" href="#PETTY_CASH" data-bs-toggle="tab">Petty Cash</a>
								</li>
							</ul>
							<div class="tab-content">

								<!-- ============ PENDING INVOICES ============ -->
								<div id="PENDING_INVOICES" class="tab-pane">
									<div class="row form-group pb-3">
										{!! $card('Sale1NotTable', 'Sale 1 Not Final', ['Invoice#', 'Date', 'Bill#', 'Account Name', 'Name Of Person', 'Remarks'], 'col-12 col-md-6', 'scrollable-div', true) !!}
										{!! $card('Pur1NotTable', 'Purchase 1 Not Final', ['Invoice#', 'Date', 'Account Name', 'Name Of Person', 'Remarks'], 'col-12 col-md-6', 'scrollable-div', true) !!}
										{!! $card('PendingSaleAgainstPur2Table', 'Pending Sale Against Pur 2', ['Invoice#', 'Date', 'Company Name', 'Customer Name', 'Name Of Person'], 'col-12 col-md-6', 'scrollable-div', true) !!}
										{!! $card('PendingSaleAgainstGodwonTable', 'Pending Sale Against Godown', ['Stock Out#', 'Date', 'Gate Pass#', 'Account Name', 'Name Of Person', 'Item Type'], 'col-12 col-md-6', 'scrollable-div', true) !!}
										{!! $card('Sale2NotTable', 'Sale 2 Not Final', ['Invoice#', 'Date', 'Pur Inv#', 'Account Name', 'Name Of Person', 'Remarks'], 'col-12 col-md-6', 'scrollable-div', true) !!}
									</div>
								</div>

								<!-- ============ BILL NOT RECEIVED ============ -->
								<div id="BILL_NOT_RECVD" class="tab-pane">
									<div class="row form-group pb-3">
										{!! $card('BillNotRECVDTable', 'Bill Not Received', ['Invoice#', 'Date', 'Bill#', 'Name Of Person', 'Bill Amount', 'Received Amount', 'Balance Amount'], 'col-12 col-md-6', 'scrollable-div', true) !!}
										{!! $card('PurNotPaidTable', 'Purchase Not Paid', ['Invoice#', 'Date', 'Bill#', 'Name Of Person', 'Bill Amount', 'Received Amount', 'Balance Amount'], 'col-12 col-md-6', 'scrollable-div', true) !!}
									</div>
								</div>

								<!-- ============ HR ============ -->
								<div id="HR" class="tab-pane">
									<div class="row form-group pb-3">
										<div class="col-12 col-md-5 mb-3">
											<section class="card">
												<header class="card-header">
													<div class="card-actions">
														<a href="#" class="card-action card-action-toggle" data-card-toggle></a>
													</div>
													<h2 class="card-title">Mill Wise HR Pipe Purchase</h2>
												</header>
												<div class="card-body">
													<canvas id="top5CustomerPerformance" style="height: 353px;width: 600px;"></canvas>
												</div>
											</section>
										</div>

										<div class="col-12 col-md-3 mb-3">
											<section class="card">
												<header class="card-header">
													<div class="card-actions">
														<a href="#" class="card-action card-action-toggle" data-card-toggle></a>
													</div>
													<h2 class="card-title">Monthly Tonnage</h2>
												</header>
												<div class="card-body">
													<canvas id="MonthlyTonage"></canvas>
												</div>
											</section>
										</div>

										<div class="col-12 col-md-4 mb-3">
											<section class="card">
												<header class="card-header">
													<div class="card-actions">
														<a href="#" class="card-action card-action-toggle" data-card-toggle></a>
													</div>
													<h2 class="card-title">Monthly Tonnage Of Customer From Purchase 2</h2>
												</header>
												<div class="card-body">
													<div class="row mb-2">
														<div class="col-lg-10">
															<div class="form-group">
																<select data-plugin-selecttwo class="form-control select2-js" id="hr_monthly_tonage_of_coa" name="account_name" onchange="getMonthlyTonageOfCustomer()">
																	<option value="" disabled selected>Select Account</option>
																	@foreach($coa as $key => $row)
																		<option value="{{$row->ac_code}}">{{$row->ac_name}}</option>
																	@endforeach
																</select>
															</div>
														</div>
														<div class="col-lg-2">
															<a class="btn btn-primary" style="padding: 0.5rem 0.6rem;" onclick="getMonthlyTonageOfCustomer()"><i class="fa fa-filter"></i></a>
														</div>
													</div>
													<div class="scrollable-div">
														<table class="table table-responsive-md table-striped mb-0">
															<thead class="sticky-tbl-header">
																<tr>
																	<th>Company Name</th>
																	<th>Tonnage</th>
																</tr>
															</thead>
															<tbody id="HRMonthlyTonageOfCust"></tbody>
														</table>
													</div>
												</div>
											</section>
										</div>

										<div class="mb-3 text-end">
											<div class="form-group" style="display: inline-block">
												<input type="month" class="form-control" id="filterHR" value="{{ date('Y-m') }}" onchange="getTabData()">
											</div>
											<a class="btn btn-primary" style="padding: 0.5rem 0.6rem;" onclick="getTabData()"><i class="fa fa-filter"></i></a>
										</div>

										{!! $card('SteelexSaleTable', 'Steelex Purchase Summary', ['Customer Name', 'Tonnage']) !!}
										{!! $card('SPMSaleTable', 'S.P.M Purchase Summary', ['Customer Name', 'Tonnage']) !!}
										{!! $card('MehboobSaleTable', 'Mehboob Purchase Summary', ['Customer Name', 'Tonnage']) !!}
										{!! $card('GodownSaleTable', 'Godown Sale Summary', ['Customer Name', 'Tonnage']) !!}
										{!! $card('Top3Cus', 'Top 10 Customers Of Purchase 2', ['Customer Name', 'Tonnage']) !!}
										{!! $card('Pur2Summary', 'Purchase 2 Summary', ['Company Name', 'Tonnage']) !!}
									</div>
								</div>

								<!-- ============ IIL ============ -->
								<div id="IIL" class="tab-pane">
									<div class="row form-group pb-3">

										<div class="col-12 col-md-5 mb-3">
											<section class="card">
												<header class="card-header">
													<div class="card-actions">
														<a href="#" class="card-action card-action-toggle" data-card-toggle></a>
													</div>
													<h2 class="card-title">Item Wise IIL Pipe Purchase</h2>
												</header>
												<div class="card-body">
													<canvas id="IILtop5CustomerPerformance" style="height: 353px;width: 600px;"></canvas>
												</div>
											</section>
										</div>

										<div class="col-12 col-md-3 mb-3">
											<section class="card">
												<header class="card-header">
													<div class="card-actions">
														<a href="#" class="card-action card-action-toggle" data-card-toggle></a>
													</div>
													<h2 class="card-title">Monthly Tonnage</h2>
												</header>
												<div class="card-body">
													<canvas id="IILMonthlyTonage"></canvas>
												</div>
											</section>
										</div>

										<div class="mb-3 text-end">
											<div class="form-group" style="display: inline-block">
												<input type="month" class="form-control" id="filterIIL" value="{{ date('Y-m') }}" onchange="getTabData()">
											</div>
											<a class="btn btn-primary" style="padding: 0.5rem 0.6rem;" onclick="getTabData()"><i class="fa fa-filter"></i></a>
										</div>

										{!! $card('CRCPurchaseTable', 'CRC Purchase Summary', ['Company Name', 'Tonnage']) !!}
										{!! $card('HRSPurchaseTable', 'HRS Purchase Summary', ['Company Name', 'Tonnage']) !!}
										{!! $card('ECOPurchaseTable', 'SS Eco 201 Purchase Summary', ['Company Name', 'Tonnage']) !!}
										{!! $card('COSMOPurchaseTable', 'SS Cosmo 304 Purchase Summary', ['Company Name', 'Tonnage']) !!}
										{!! $card('CRCSaleTable', 'CRC Sale Summary', ['Company Name', 'Tonnage']) !!}
										{!! $card('HRSSaleTable', 'HRS Sale Summary', ['Company Name', 'Tonnage']) !!}
										{!! $card('ECOSaleTable', 'SS Eco 201 Sale Summary', ['Company Name', 'Tonnage']) !!}
										{!! $card('COSMOSaleTable', 'SS Cosmo 304 Sale Summary', ['Company Name', 'Tonnage']) !!}
									</div>
								</div>

								<!-- ============ GIRDER ============ -->
								<div id="GARDER" class="tab-pane">
									<div class="row form-group pb-3">

										<div class="mb-3 text-end">
											<div class="form-group" style="display: inline-block">
												<input type="month" class="form-control" id="filterGARDER" value="{{ date('Y-m') }}" onchange="getTabData()">
											</div>
											<a class="btn btn-primary" style="padding: 0.5rem 0.6rem;" onclick="getTabData()"><i class="fa fa-filter"></i></a>
										</div>

										{!! $card('GarderPurTable', 'Girder / TR Purchase Summary', ['Company Name', 'Tonnage'], 'col-12 col-md-4') !!}
										{!! $card('GarderSaleTable', 'Girder / TR Sale Summary', ['Customer Name', 'Tonnage'], 'col-12 col-md-4') !!}
									</div>
								</div>

								<!-- ============ ITEM OF THE MONTH ============ -->
								<div id="ITEM_OF_MONTH" class="tab-pane">
									<div class="row form-group pb-3">

										<div class="mb-3 text-end">
											<div class="form-group" style="display: inline-block">
												<input type="month" class="form-control" id="filterITEM_OF_MONTH" value="{{ date('Y-m') }}" onchange="getTabData()">
											</div>
											<a class="btn btn-primary" style="padding: 0.5rem 0.6rem;" onclick="getTabData()"><i class="fa fa-filter"></i></a>
										</div>

										{!! $card('HRItemByWeightTable', 'HR Item Of The Month By Weight', ['Item Name', 'Tonnage']) !!}
										{!! $card('HRItemByQtyTable', 'HR Item Of The Month By Qty', ['Item Name', 'Quantity']) !!}
										{!! $card('WTItemByWeightTable', 'Water HR Item Of The Month By Weight', ['Item Name', 'Tonnage']) !!}
										{!! $card('WTItemByQtyTable', 'Water HR Item Of The Month By Qty', ['Item Name', 'Quantity']) !!}
										{!! $card('CRCItemByWeightTable', 'CRC Item Of The Month By Weight', ['Item Name', 'Tonnage']) !!}
										{!! $card('CRCItemByQtyTable', 'CRC Item Of The Month By Qty', ['Item Name', 'Quantity']) !!}
										{!! $card('HRSItemByWeightTable', 'HRS Item Of The Month By Weight', ['Item Name', 'Tonnage']) !!}
										{!! $card('HRSItemByQtyTable', 'HRS Item Of The Month By Qty', ['Item Name', 'Quantity']) !!}
										{!! $card('COSMOItemByWeightTable', 'Cosmo 304 Item Of The Month By Weight', ['Item Name', 'Tonnage']) !!}
										{!! $card('COSMOItemByQtyTable', 'Cosmo 304 Item Of The Month By Qty', ['Item Name', 'Quantity']) !!}
										{!! $card('ECOItemByWeightTable', 'Eco 201 Item Of The Month By Weight', ['Item Name', 'Tonnage']) !!}
										{!! $card('ECOItemByQtyTable', 'Eco 201 Item Of The Month By Qty', ['Item Name', 'Quantity']) !!}
									</div>
								</div>

								<!-- ============ ANNUAL ============ -->
								<div id="ANNUAL" class="tab-pane">
									<div class="row form-group pb-3">

										<div class="mb-3 text-end">
											<div class="form-group" style="display: inline-block">
												<input type="month" class="form-control" id="filterANNUALFrom" value="{{ date('Y-01') }}" onchange="getTabData()">
											</div>

											<span> To </span>
											<div class="form-group" style="display: inline-block">
												<input type="month" class="form-control" id="filterANNUALTo" value="{{ date('Y-m') }}" onchange="getTabData()">
											</div>
											<a class="btn btn-primary" style="padding: 0.5rem 0.6rem;" onclick="getTabData()"><i class="fa fa-filter"></i></a>
										</div>

										{!! $card('AnnualSaleTable', 'Annual Sale', ['Sale Type', 'Amount', 'Tonnage'], 'col-12 col-md-6') !!}
										{!! $card('AnnualPurTable', 'Annual Purchase', ['Pur Type', 'Amount', 'Tonnage'], 'col-12 col-md-6') !!}
									</div>
								</div>

								<!-- ============ UNADJUSTED VOUCHERS ============ -->
								<div id="UV" class="tab-pane">
									<div class="row form-group pb-3">
										{!! $card('UVSaleTable', 'Unadjusted Sales Ageing Voucher', ['JV2-ID', 'JV2-Date', 'Account Name', 'Voucher Amount', 'Adjusted Amount', 'Unadjusted Amount', 'Return Amount', 'Remaining Amount'], 'col-12 col-md-6') !!}
										{!! $card('UVPurTable', 'Unadjusted Purchase Ageing Voucher', ['JV2-ID', 'JV2-Date', 'Account Name', 'Voucher Amount', 'Adjusted Amount', 'Unadjusted Amount', 'Return Amount', 'Remaining Amount'], 'col-12 col-md-6') !!}
										{!! $card('WrongSaleTable', 'Deleted Sales Ageing Voucher', ['JV2-ID', 'Sales-ID', 'Account Name'], 'col-12 col-md-6') !!}
										{!! $card('WrongPurTable', 'Deleted Purchase Ageing Voucher', ['JV2-ID', 'Pur-ID', 'Account Name'], 'col-12 col-md-6') !!}
										{!! $card('EditedSaleACTable', 'Edited Sale Please Check Voucher', ['Date', 'Invoice', 'Account Name', 'Amount'], 'col-12 col-md-6') !!}
										{!! $card('EditedPurACTable', 'Edited Purchase Please Check Voucher', ['Date', 'Invoice', 'Account Name', 'Amount'], 'col-12 col-md-6') !!}
										{!! $card('WrongSaleACTable', 'Wrong Account Selected In Sales Ageing Voucher', ['JV2-ID', 'Account Name In Voucher', 'Account Name In Sales Ageing'], 'col-12 col-md-6') !!}
										{!! $card('WrongPurACTable', 'Wrong Account Selected In Purchase Ageing Voucher', ['JV2-ID', 'Account Name In Voucher', 'Account Name In Purchase Ageing'], 'col-12 col-md-6') !!}
									</div>
								</div>

								<!-- ============ OVER DAYS ============ -->
								<div id="OVER_DAYS" class="tab-pane">
									<div class="row form-group pb-3">
										{!! $card('ODSalesInvTable', 'Over Days Sales Invoices', ['Account Name', 'Invoice Id', 'Invoice Date', 'Bill Amount', 'Received Amount', 'Remaining Amount', 'Days Cross'], 'col-12 col-md-6', 'scrollable-div2') !!}
										{!! $card('ODPurInvTable', 'Over Days Purchase Invoices', ['Account Name', 'Invoice Id', 'Invoice Date', 'Bill Amount', 'Received Amount', 'Remaining Amount', 'Days Cross'], 'col-12 col-md-6', 'scrollable-div2') !!}
									</div>
								</div>

								<!-- ============ OVER DUES ============ -->
								<div id="OVER_DUES" class="tab-pane">
									<div class="row form-group pb-3">
										{!! $card('ODRecvAccTable', 'Over Dues Account Receivables', ['Account Name', 'Amount Limit', 'Balance', 'UnPaid Amount'], 'col-12 col-md-6', 'scrollable-div2') !!}
										{!! $card('ODPayAccTable', 'Over Dues Account Payables', ['Account Name', 'Amount Limit', 'Balance', 'UnPaid Amount'], 'col-12 col-md-6', 'scrollable-div2') !!}
									</div>
								</div>

								<!-- ============ PDC ============ -->
								<div id="PDC" class="tab-pane">
									<div class="row form-group pb-3">
										{!! $card('RecPDCTable', 'Received PDCs', ['PDC ID', 'Chq Date', 'Account Name', 'Detail', 'Amount'], 'col-12 col-md-6', 'scrollable-div2') !!}
										{!! $card('PaidPDCTable', 'Paid PDCs', ['PDC ID', 'Chq Date', 'Account Name', 'Detail', 'Amount'], 'col-12 col-md-6', 'scrollable-div2') !!}
									</div>
								</div>

								<!-- ============ PETTY CASH ============ -->
								<div id="PETTY_CASH" class="tab-pane">

									<div class="row form-group pb-3">

										<div class="col-12 col-md-6 mb-3">
											<section class="card">

												<header class="card-header">
													<div class="card-actions">
														<a href="#" class="card-action card-action-toggle" data-card-toggle></a>
													</div>
													<h2 class="card-title">Petty Cash Detail</h2>
												</header>

												<div class="card-body">

													<div class="row mb-3 align-items-end">

														<!-- Account Select -->
														<div class="col-lg-4 col-md-6">
															<div class="form-group mb-0">
																<select data-plugin-selecttwo
																	class="form-control select2-js"
																	id="petty_cash_account_name"
																	name="petty_account_name"
																	{{ $activeUserId == 2 ? '' : 'disabled' }}
																	required>

																	<option value="" disabled>Select Account</option>

																	@foreach($emply as $row)
																		<option value="{{$row->id}}"
																			{{ $row->id == $activeUserId ? 'selected' : '' }}>
																			{{$row->name}}
																		</option>
																	@endforeach

																</select>
															</div>
														</div>

														<!-- Entry + Balance -->
														<div class="col-lg-4 col-md-6 d-flex align-items-center">

															<button type="button"
																id="newPettyEntryBtn"
																class="modal-with-form btn btn-primary me-3"
																href="#AddPettyCash"
																style="height: 38px;">
																<i class="fas fa-plus"></i> New Entry
															</button>

															<div style="line-height:1;">
																<div style="font-size:13px; color:#6c757d;">Balance</div>
																<div id="pettyCashBalance"
																	class="text-danger"
																	style="font-size:20px; font-weight:600;">
																	0
																</div>
															</div>

														</div>

													</div>

													<div class="scrollable-div2">
														<table class="table table-bordered table-striped mb-0">

															<thead class="sticky-tbl-header">
																<tr>
																	<th>Date</th>
																	<th>Detail</th>
																	<th>Add / IN</th>
																	<th>Less / OUT</th>
																	<th>Action</th>
																</tr>
															</thead>

															<tbody id="PettyCashTable"></tbody>

														</table>
													</div>

												</div>

											</section>
										</div>

									</div>
								</div>

							</div>
						</div>

					</div>
					<!-- end: page -->
				</section>
			</div>
		</section>

		<div id="AddPettyCash" class="modal-block modal-block-primary mfp-hide">
			<section class="card">

				<form id="pettyCashForm" method="post" action="{{ route('store-petty') }}" onkeydown="return event.target.tagName === 'TEXTAREA' || event.key != 'Enter';">
					@csrf
					<header class="card-header d-flex align-items-center">
						<h2 class="card-title">Add Petty Cash</h2>
					</header>

					<div class="card-body">
						<div class="row form-group">

							<div class="col-lg-6 mb-2">
								<label>Name<span style="color: red;"><strong>*</strong></span></label>

								<select
									data-plugin-selecttwo
									class="form-control select2-js"
									id="petty_account_name"
									name="user_id_name"
									{{ $activeUserId == 2 ? '' : 'disabled' }}
									required>

									<option value="" disabled selected>Select Account</option>
									@foreach($emply as $key => $row)
										<option value="{{$row->id}}">{{$row->name}}</option>
									@endforeach
								</select>

								<!-- Posted value (the select above is disabled for most users, so it is not submitted) -->
								<input type="hidden" name="user_id_hidden" id="user_id_hidden">
							</div>

							<div class="col-lg-6 mb-2">
								<label>Date</label>
								<input type="date" class="form-control" placeholder="Date" name="date" value="{{ date('Y-m-d') }}" required>
							</div>

							<div class="col-lg-6 mb-2">
								<label>Add<span style="color: red;"><strong>*</strong></span></label>
								<input type="number" class="form-control" placeholder="Add" value="0" step="any" name="debit" required>
							</div>
							<div class="col-lg-6 mb-2">
								<label>Less<span style="color: red;"><strong>*</strong></span></label>
								<input type="number" class="form-control" placeholder="Less" value="0" step="any" name="credit" required>
							</div>
							<div class="col-lg-12 mb-2">
								<label>Detail</label>
								<textarea rows="4" cols="50" class="form-control cust-textarea" placeholder="Detail" name="detail"></textarea>
							</div>

						</div>
						<footer class="card-footer">
							<div class="row">
								<div class="col-md-12 text-end">
									<button type="submit" class="btn btn-primary">Add Petty Cash</button>
									<button type="button" class="btn btn-default modal-dismiss">Cancel</button>
								</div>
							</div>
						</footer>
					</div>
				</form>
			</section>
		</div>


		<div id="UpdatePettyCash" class="modal-block modal-block-primary mfp-hide" style="z-index: 1050">
			<section class="card">
				<form id="updatePettyCashForm" method="post" action="{{ route('update-petty') }}" onkeydown="return event.target.tagName === 'TEXTAREA' || event.key != 'Enter';">
					@csrf

					<header class="card-header">
						<h2 class="card-title">Update Petty Cash Entry</h2>
					</header>

					<div class="card-body">
						<div class="row form-group">

							<div class="col-lg-6 mb-2">
								<label>ID</label>
								<input type="number" class="form-control" id="update_id" disabled>
								<input type="hidden" name="update_id" id="update_id_view">
							</div>

							<div class="col-lg-6 mb-2">
								<label>Date</label>
								<input type="date" class="form-control" id="update_date" name="update_date" value="{{ date('Y-m-d') }}" required>
							</div>

							<div class="col-lg-6 mb-2">
								<label>Name<span class="text-danger">*</span></label>
								<select
									data-plugin-selecttwo
									class="form-control select2-js"
									id="petty_account_name_update"
									name="user_id_name"
									{{ $activeUserId == 2 ? '' : 'disabled' }}
									required>

									<option value="" disabled>Select Account</option>
									@foreach($emply as $row)
										<option value="{{ $row->id }}">{{ $row->name }}</option>
									@endforeach
								</select>

								<input type="hidden" name="user_id_hidden" id="user_id_hidden_update">
							</div>

							<div class="col-lg-3 mb-2">
								<label>Add<span class="text-danger">*</span></label>
								<input type="number" class="form-control" id="update_add" name="update_add" value="0" step="any" required>
							</div>

							<div class="col-lg-3 mb-2">
								<label>Less<span class="text-danger">*</span></label>
								<input type="number" class="form-control" id="update_less" name="update_less" value="0" step="any" required>
							</div>

							<div class="col-lg-12 mb-2">
								<label>Detail</label>
								<textarea class="form-control cust-textarea" rows="4" id="update_detail" name="update_detail" placeholder="Detail"></textarea>
							</div>

						</div>
					</div>

					<footer class="card-footer">
						<div class="row">
							<div class="col-md-12 text-end">
								<button type="submit" class="btn btn-primary">Update Petty Cash Entry</button>
								<button type="button" class="btn btn-default modal-dismiss">Cancel</button>
							</div>
						</div>
					</footer>

				</form>
			</section>
		</div>


		@include('layouts.footerlinks')

	<script>

		/* =========================================================
		   Small helpers
		   ========================================================= */
		function esc(v) {
			return String(v == null ? '' : v)
				.replace(/&/g, '&amp;')
				.replace(/</g, '&lt;')
				.replace(/>/g, '&gt;')
				.replace(/"/g, '&quot;')
				.replace(/'/g, '&#39;');
		}

		function num(v) {
			var n = parseFloat(v);
			return isNaN(n) ? 0 : n;
		}

		// "a b" from several parts, skipping empty ones
		function words() {
			var out = [];
			for (var i = 0; i < arguments.length; i++) {
				if (arguments[i] != null && arguments[i] !== '') out.push(arguments[i]);
			}
			return out.join(' ');
		}

		function fmtDate(v, format) {
			return v ? moment(v).format(format || 'D-M-YY') : '';
		}

		// <td> with escaped text
		function td(v, cls) {
			return '<td' + (cls ? ' class="' + cls + '"' : '') + '>' + esc(v) + '</td>';
		}

		function loadingRow(cols) {
			return '<tr><td colspan="' + cols + '" class="text-center">Loading...</td></tr>';
		}
		function emptyRow(cols) {
			return '<tr><td colspan="' + cols + '" class="text-center">No records found</td></tr>';
		}
		function errorRow(cols, msg) {
			return '<tr><td colspan="' + cols + '" class="text-center text-danger">' + esc(msg || 'Error loading data') + '</td></tr>';
		}

		// ids = { tbodyId: columnCount }
		function showLoading(ids) {
			$.each(ids, function (id, cols) { $('#' + id).html(loadingRow(cols)); });
		}
		function showError(ids, msg) {
			$.each(ids, function (id, cols) { $('#' + id).html(errorRow(cols, msg)); });
		}

		// Build rows from an array with a row-builder function
		function renderRows(id, data, cols, builder) {
			var rows = '';
			$.each(data || [], function (i, v) { rows += builder(v, i); });
			$('#' + id).html(rows || emptyRow(cols));
		}

		// Two column table (name + number), optional total row
		function renderTwoCol(id, data, nameKey, valKey, withTotal) {
			var rows = '', total = 0;
			$.each(data || [], function (i, v) {
				var w = num(v[valKey]);
				total += w;
				rows += '<tr>' + td(v[nameKey]) + td(w) + '</tr>';
			});
			if (withTotal) {
				rows += '<tr><td><strong>Total</strong></td><td class="text-danger"><strong>' + total.toFixed(2) + '</strong></td></tr>';
			}
			$('#' + id).html(rows || emptyRow(2));
		}

		function amountOrBlank(v) {
			return v ? num(v).toFixed(0) : '';
		}

		function numberToWords(n) {
			return (typeof convertCurrencyToWords === 'function') ? convertCurrencyToWords(n) : '';
		}

		function getDaySuffix(day) {
			if (day >= 11 && day <= 13) {
				return day + 'th';
			}
			switch (day % 10) {
				case 1: return day + 'st';
				case 2: return day + 'nd';
				case 3: return day + 'rd';
				default: return day + 'th';
			}
		}

		/* =========================================================
		   Page start: date, show/hide amounts switch
		   ========================================================= */
		$(document).ready(function () {
			var now = new Date();
			var day = getDaySuffix(now.getDate());
			var formattedDate = now.toLocaleString('en-GB', { weekday: 'long' }) + ', ' + day + ' ' +
				now.toLocaleString('en-GB', { month: 'long' }) + ' ' + now.getFullYear();
			document.getElementById('currentDate').innerText = formattedDate;

			// The switch only exists for roles 1 and 2
			var toggleSwitch = document.getElementById('ShowDatatoggleSwitch');
			if (toggleSwitch) {
				toggleSwitch.checked = true; // checked = amounts hidden (default)
				handleToggleSwitch(toggleSwitch);
			}
		});

		var countersTimers = [];

		function handleToggleSwitch(switchElement) {
			// Stop animations that are still running
			countersTimers.forEach(function (t) { clearInterval(t); });
			countersTimers = [];

			var containers = document.querySelectorAll('.data-container');

			if (switchElement.checked) {
				containers.forEach(function (c) { c.classList.add('switch-off'); });
				return;
			}

			containers.forEach(function (c) { c.classList.remove('switch-off'); });

			// Count-up animation, started once per number
			var duration = 2000;
			var frameRate = 60;
			var totalFrames = Math.round(duration / (1000 / frameRate));

			document.querySelectorAll('.actual-data strong').forEach(function (element) {
				var totalBalance = parseFloat(element.dataset.value || 0) || 0;

				if (totalBalance === 0) {
					element.textContent = '0';
					return;
				}

				var frame = 0;
				var timer = setInterval(function () {
					frame++;
					if (frame >= totalFrames) {
						clearInterval(timer);
						element.textContent = totalBalance.toLocaleString();
						return;
					}
					element.textContent = Math.trunc((frame / totalFrames) * totalBalance).toLocaleString();
				}, 1000 / frameRate);
				countersTimers.push(timer);
			});
		}

		/* =========================================================
		   Charts
		   ========================================================= */
		const mills = ['8', '10', '11', '9'];

		const colors = [
			'rgba(220, 53, 69, 1)',
			'rgba(0, 136, 204, 1)',
			'rgba(25, 135, 84, 1)',
			'rgba(219, 150, 81, 1)',
			'rgba(43, 170, 177, 1)'
		];

		function generateChartDatasets(data, mills, colors) {
			data = data || [];
			var groupedData = data.reduce(function (acc, item) {
				if (!acc[item.dat3]) acc[item.dat3] = [];
				acc[item.dat3].push(item);
				return acc;
			}, {});

			var chartLabels = Object.keys(groupedData);
			var datasets = [];

			mills.forEach(function (mill, index) {
				var dataForMill = chartLabels.map(function (dat) {
					var millData = groupedData[dat].find(function (item) { return item.mill_code.toString() === mill; });
					return millData ? millData.total_weight : 0;
				});

				var millName = chartLabels
					.map(function (dat) {
						var m = groupedData[dat].find(function (item) { return item.mill_code.toString() === mill; });
						return m ? m.mill_name : null;
					})
					.find(function (name) { return name; }) || ('Mill ' + mill);

				datasets.push({
					label: millName,
					data: dataForMill,
					backgroundColor: colors[index] || 'rgba(0, 0, 0, 0.5)',
					stack: 'Stack ' + index
				});
			});

			// "Others" = mills that are not in the list above
			var othersData = chartLabels.map(function (dat) {
				return groupedData[dat].reduce(function (acc, item) {
					if (!mills.includes(item.mill_code.toString())) acc += item.total_weight;
					return acc;
				}, 0);
			});

			datasets.push({
				label: 'Others',
				data: othersData,
				backgroundColor: 'rgba(200, 200, 200, 1)',
				stack: 'Stack Others'
			});

			return { datasets: datasets, chartLabels: chartLabels };
		}

		function generateChartDatasetsforIIL(data, groups, colors) {
			data = data || [];
			var groupedData = data.reduce(function (acc, item) {
				if (!acc[item.dat]) acc[item.dat] = [];
				acc[item.dat].push(item);
				return acc;
			}, {});

			var chartLabels = Object.keys(groupedData);
			var datasets = [];

			groups.forEach(function (group, index) {
				var dataForGroup = chartLabels.map(function (dat) {
					var row = groupedData[dat].find(function (item) { return item.item_group_name.toString() === group; });
					return row ? row.total_weight : 0;
				});

				var groupName = chartLabels
					.map(function (dat) {
						var r = groupedData[dat].find(function (item) { return item.item_group_name.toString() === group; });
						return r ? r.mill_name : null;
					})
					.find(function (name) { return name; }) || group;

				datasets.push({
					label: groupName,
					data: dataForGroup,
					backgroundColor: colors[index] || 'rgba(0, 0, 0, 0.5)',
					stack: 'Stack ' + index
				});
			});

			return { datasets: datasets, chartLabels: chartLabels };
		}

		const MonthlyTonage = document.getElementById('MonthlyTonage');
		const IILMonthlyTonage = document.getElementById('IILMonthlyTonage');
		let monthlyTonageChart;
		let top5CustomerPerformanceChart;
		let IILmonthlyTonageChart;
		let IILtop5CustomerPerformanceChart;

		var millColors = {
			'STEELEX SURYA ENTERPRISES': 'rgba(220, 53, 69, 1)',
			'STEELEX BAITUL HADID': 'rgba(219, 150, 81, 1)',
			'S.P.M': 'rgba(0, 136, 204, 1)',
			'MEHBOOB PIPE': 'rgba(25, 135, 84, 1)'
		};

		function groupByMillCode(mills, data) {
			var result = { labels: [], data: [], backgroundColor: [] };
			var groups = {};

			mills.forEach(function (mill) {
				groups[mill] = { weight: 0, name: '', backgroundColor: '' };
			});
			groups['Others'] = { weight: 0, name: 'Others', backgroundColor: 'rgba(200, 200, 200, 1)' };

			(data || []).forEach(function (item) {
				var millCode = item.mill_code.toString();

				if (!mills.includes(millCode)) {
					groups['Others'].weight += item.total_weight;
				} else {
					groups[millCode].weight += item.total_weight;
					groups[millCode].name = item.mill_name;
					groups[millCode].backgroundColor = millColors[item.mill_name] || groups[millCode].backgroundColor;
				}
			});

			for (var key in groups) {
				if (groups[key].weight > 0) {
					result.labels.push(groups[key].name);
					result.data.push(groups[key].weight);
					result.backgroundColor.push(groups[key].backgroundColor);
				}
			}
			return result;
		}

		function IILgroupByMillCode(itemGroups, colors, data) {
			var result = { labels: [], data: [], backgroundColor: [] };
			var groups = {};

			itemGroups.forEach(function (itemGroup, index) {
				// same colour as the bar chart uses for this group
				groups[itemGroup] = { weight: 0, name: itemGroup, backgroundColor: colors[index % colors.length] };
			});

			(data || []).forEach(function (item) {
				var group = groups[item.item_group_name];
				if (!group) return; // group not in the list, skip
				group.weight += item.total_weight;
			});

			for (var key in groups) {
				if (groups[key].weight > 0) {
					result.labels.push(groups[key].name);
					result.data.push(groups[key].weight);
					result.backgroundColor.push(groups[key].backgroundColor);
				}
			}
			return result;
		}

		/* =========================================================
		   HR: monthly tonnage of one customer
		   ========================================================= */
		function getMonthlyTonageOfCustomer() {
			var month = document.getElementById('filterHR').value;
			var accName = document.getElementById('hr_monthly_tonage_of_coa').value;

			if (!accName) {
				return; // no customer chosen yet
			}

			$.ajax({
				type: "GET",
				url: '/dashboard-tabs/hr/monthlyTonageOfCustomer',
				data: { month: month, acc_name: accName },
				beforeSend: function () {
					$('#HRMonthlyTonageOfCust').html(loadingRow(2));
				},
				success: function (result) {
					var rows = '';
					var totalWeight = 0;

					$.each(result || [], function (index, value) {
						var weight = num(value['weight']);
						totalWeight += weight;
						rows += '<tr>' + td(value['company_name']) + td(weight || '') + '</tr>';
					});

					rows += '<tr><td><strong>Total</strong></td><td class="text-danger"><strong>' + totalWeight.toFixed(2) + '</strong></td></tr>';
					$('#HRMonthlyTonageOfCust').html(rows);
				},
				error: function () {
					$('#HRMonthlyTonageOfCust').html(errorRow(2, 'Error loading HR Monthly Tonnage Of Customer data'));
				}
			});
		}

		/* =========================================================
		   Tabs: each tab loads its own data when it is opened
		   ========================================================= */
		function loadPendingInvoices() {
			var ids = {
				Sale1NotTable: 6, Pur1NotTable: 5, Sale2NotTable: 6,
				PendingSaleAgainstPur2Table: 5, PendingSaleAgainstGodwonTable: 6
			};
			showLoading(ids);

			$.ajax({
				type: "GET",
				url: '/dashboard-tabs/pending-invoices',
				success: function (result) {
					renderRows('Sale1NotTable', result['sale1_not'], 6, function (v) {
						return '<tr>' + td(words(v['prefix'], v['Sal_inv_no'])) + td(fmtDate(v['sa_date']), 'text-center') +
							td(v['pur_ord_no']) + td(v['account_name']) + td(v['Cash_pur_name']) + td(v['Sales_remarks']) + '</tr>';
					});

					renderRows('Pur1NotTable', result['pur1_not'], 5, function (v) {
						return '<tr>' + td(words(v['prefix'], v['pur_id'])) + td(fmtDate(v['pur_date']), 'text-center') +
							td(v['ac_name']) + td(v['cash_saler_name']) + td(v['pur_remarks']) + '</tr>';
					});

					renderRows('Sale2NotTable', result['sale2_not'], 6, function (v) {
						return '<tr>' + td(words(v['prefix'], v['Sal_inv_no'])) + td(fmtDate(v['sa_date']), 'text-center') +
							td(v['pur_inv']) + td(v['ac_name']) + td(v['name_of']) + td(v['remarks']) + '</tr>';
					});

					renderRows('PendingSaleAgainstPur2Table', result['pending_sale_against_pur2'], 5, function (v) {
						return '<tr>' + td(words(v['prefix'], v['Sale_inv_no'])) + td(fmtDate(v['sa_date']), 'text-center') +
							td(v['ac_name']) + td(v['customer_name']) + td(v['Cash_pur_name']) + '</tr>';
					});

					renderRows('PendingSaleAgainstGodwonTable', result['pending_sale_against_tstockout'], 6, function (v) {
						var itemType = v['item_type'] == 1 ? '<strong>Pipes</strong>' : (v['item_type'] == 2 ? '<strong>Girder / TR</strong>' : '');
						return '<tr>' + td(words(v['prefix'], v['Sal_inv_no'])) + td(fmtDate(v['sa_date']), 'text-center') +
							td(v['mill_gate']) + td(v['ac_name']) + td(v['cash_pur_name']) + '<td>' + itemType + '</td></tr>';
					});
				},
				error: function () {
					showError(ids, 'Error loading Pending Invoices data');
				}
			});
		}

		function invoiceCell(link, text) {
			return link ? '<td><a href="' + link + '" target="_blank">' + esc(text) + '</a></td>' : td(text);
		}

		function loadBillNotReceived() {
			var ids = { BillNotRECVDTable: 7, PurNotPaidTable: 7 };
			showLoading(ids);

			$.ajax({
				type: "GET",
				url: '/dashboard-tabs/bill-not',
				success: function (result) {
					renderRows('BillNotRECVDTable', result.bill_not_recvd, 7, function (v) {
						var link = '';
						var id = encodeURIComponent(v.Sal_inv_no || '');
						if (v.sale_prefix === 'Sal-') {
							link = '/sales/saleinvoice/view/' + id;
						} else if (v.sale_prefix === 'SP-') {
							link = '/sales2/show/' + id;
						}
						return '<tr>' + invoiceCell(link, (v.sale_prefix || '') + (v.Sal_inv_no || '')) +
							td(fmtDate(v.bill_date), 'text-center') +
							td(words(v.sales_pur_ord_no, v.tsales_pur_ord_no)) +
							td(words(v.Cash_pur_name, v.Cash_name)) +
							td(v.bill_amount || '') + td(v.ttl_jv_amt || '') + td(v.remaining_amount || '') + '</tr>';
					});

					renderRows('PurNotPaidTable', result.pur_not_paid, 7, function (v) {
						var link = '';
						var id = encodeURIComponent(v.Sal_inv_no || '');
						if (v.sale_prefix === 'Pur-') {
							link = '/purchase1/show/' + id;
						} else if (v.sale_prefix === 'PP-') {
							link = '/purchase2/show/' + id;
						}
						return '<tr>' + invoiceCell(link, (v.sale_prefix || '') + (v.Sal_inv_no || '')) +
							td(fmtDate(v.bill_date), 'text-center') +
							td(words(v.sales_pur_ord_no, v.tsales_pur_ord_no)) +
							td(words(v.Cash_pur_name, v.Cash_name, v.remarks)) +
							td(v.bill_amount || 0, 'text-end') + td(v.ttl_jv_amt || 0, 'text-end') + td(v.remaining_amount || 0, 'text-end') + '</tr>';
					});
				},
				error: function () {
					showError(ids, 'Error loading data');
				}
			});
		}

		function loadHR() {
			var ids = { SteelexSaleTable: 2, SPMSaleTable: 2, MehboobSaleTable: 2, GodownSaleTable: 2, Top3Cus: 2, Pur2Summary: 2 };
			showLoading(ids);

			var month = document.getElementById('filterHR').value;

			$('.chart-loading').remove();

			$.ajax({
				type: "GET",
				url: '/dashboard-tabs/hr',
				data: { month: month },
				beforeSend: function () {
					$('#top5CustomerPerformance').parent().append('<div class="chart-loading text-center">Loading chart...</div>');
					$('#MonthlyTonage').parent().append('<div class="chart-loading text-center">Loading chart...</div>');
				},
				success: function (result) {
					$('.chart-loading').remove();

					var chartData = generateChartDatasets(result['dash_pur_2_summary_monthly_companywise'], mills, colors);

					if (top5CustomerPerformanceChart) {
						top5CustomerPerformanceChart.destroy();
					}

					var top5CustomerPerformance = document.getElementById('top5CustomerPerformance');
					top5CustomerPerformance.width = 600;
					top5CustomerPerformance.height = 353;

					top5CustomerPerformanceChart = new Chart(top5CustomerPerformance, {
						type: 'bar',
						data: { labels: chartData.chartLabels, datasets: chartData.datasets }
					});

					var groupedData = groupByMillCode(mills, result['dash_pur_2_summary_monthly_companywise_for_donut']);

					if (monthlyTonageChart) {
						monthlyTonageChart.destroy();
					}

					monthlyTonageChart = new Chart(MonthlyTonage, {
						type: 'doughnut',
						data: {
							labels: groupedData.labels,
							datasets: [{ data: groupedData.data, backgroundColor: groupedData.backgroundColor }]
						}
					});

					renderTwoCol('SteelexSaleTable', result['steelex'], 'ac_name', 'weight', true);
					renderTwoCol('SPMSaleTable', result['spm'], 'ac_name', 'weight', true);
					renderTwoCol('MehboobSaleTable', result['mehboob'], 'ac_name', 'weight', true);
					renderTwoCol('GodownSaleTable', result['godown'], 'ac_name', 'weight', true);
					renderTwoCol('Top3Cus', result['top_customers_of_pur2'], 'ac_name', 'weight', false);
					renderTwoCol('Pur2Summary', result['pur2summary'], 'company_name', 'weight', true);

					// keep the "customer tonnage" box in step with the month filter
					if ($('#hr_monthly_tonage_of_coa').val()) {
						getMonthlyTonageOfCustomer();
					}
				},
				error: function () {
					$('.chart-loading').remove();
					showError(ids, 'Error loading data');
				}
			});
		}

		function loadIIL() {
			var ids = {
				CRCPurchaseTable: 2, HRSPurchaseTable: 2, ECOPurchaseTable: 2, COSMOPurchaseTable: 2,
				CRCSaleTable: 2, HRSSaleTable: 2, ECOSaleTable: 2, COSMOSaleTable: 2
			};
			showLoading(ids);

			var month = document.getElementById('filterIIL').value;

			$.ajax({
				type: "GET",
				url: '/dashboard-tabs/iil',
				data: { month: month },
				success: function (result) {
					var itemGroupNames = (result['item_group_name'] || []).map(function (item) { return item.item_group_name; });

					var chartData = generateChartDatasetsforIIL(result['dash_chart_for_item_group'], itemGroupNames, colors);

					if (IILtop5CustomerPerformanceChart) {
						IILtop5CustomerPerformanceChart.destroy();
					}

					var IILtop5CustomerPerformance = document.getElementById('IILtop5CustomerPerformance');
					IILtop5CustomerPerformance.width = 600;
					IILtop5CustomerPerformance.height = 353;

					IILtop5CustomerPerformanceChart = new Chart(IILtop5CustomerPerformance, {
						type: 'bar',
						data: { labels: chartData.chartLabels, datasets: chartData.datasets }
					});

					var groupedData = IILgroupByMillCode(itemGroupNames, colors, result['dash_chart_for_item_group_for_donut']);

					if (IILmonthlyTonageChart) {
						IILmonthlyTonageChart.destroy();
					}

					IILmonthlyTonageChart = new Chart(IILMonthlyTonage, {
						type: 'doughnut',
						data: {
							labels: groupedData.labels,
							datasets: [{ data: groupedData.data, backgroundColor: groupedData.backgroundColor }]
						}
					});

					renderTwoCol('CRCPurchaseTable', result['CRC'], 'company_name', 'ttl_weight', true);
					renderTwoCol('HRSPurchaseTable', result['HRS'], 'company_name', 'ttl_weight', true);
					renderTwoCol('ECOPurchaseTable', result['ECO'], 'company_name', 'ttl_weight', true);
					renderTwoCol('COSMOPurchaseTable', result['COSMO'], 'company_name', 'ttl_weight', true);
					renderTwoCol('CRCSaleTable', result['CRC_SALE'], 'company_name', 'ttl_weight', true);
					renderTwoCol('HRSSaleTable', result['HRS_SALE'], 'company_name', 'ttl_weight', true);
					renderTwoCol('ECOSaleTable', result['ECO_SALE'], 'company_name', 'ttl_weight', true);
					renderTwoCol('COSMOSaleTable', result['COSMO_SALE'], 'company_name', 'ttl_weight', true);
				},
				error: function () {
					showError(ids, 'Error loading data');
				}
			});
		}

		function loadGirder() {
			var ids = { GarderPurTable: 2, GarderSaleTable: 2 };
			showLoading(ids);

			var month = document.getElementById('filterGARDER').value;

			$.ajax({
				type: "GET",
				url: '/dashboard-tabs/garder',
				data: { month: month },
				success: function (result) {
					renderTwoCol('GarderPurTable', result['garder_mill'], 'ac_name', 'weight', true);
					renderTwoCol('GarderSaleTable', result['garder_customer'], 'ac_name', 'tt_weight', true);
				},
				error: function () {
					showError(ids, 'Error loading Girder data');
				}
			});
		}

		function loadItemOfMonth() {
			var ids = {
				HRItemByWeightTable: 2, HRItemByQtyTable: 2, WTItemByWeightTable: 2, WTItemByQtyTable: 2,
				CRCItemByWeightTable: 2, CRCItemByQtyTable: 2, HRSItemByWeightTable: 2, HRSItemByQtyTable: 2,
				COSMOItemByWeightTable: 2, COSMOItemByQtyTable: 2, ECOItemByWeightTable: 2, ECOItemByQtyTable: 2
			};
			showLoading(ids);

			var month = document.getElementById('filterITEM_OF_MONTH').value;

			$.ajax({
				type: "GET",
				url: '/dashboard-tabs/item-of-the-month',
				data: { month: month },
				success: function (result) {
					renderTwoCol('HRItemByWeightTable', result.hrbyweight, 'item_name', 'weight', false);
					renderTwoCol('HRItemByQtyTable', result.hrbyqty, 'item_name', 'qty', false);
					renderTwoCol('WTItemByWeightTable', result.wtbyweight, 'item_name', 'weight', false);
					renderTwoCol('WTItemByQtyTable', result.wtbyqty, 'item_name', 'qty', false);
					renderTwoCol('CRCItemByWeightTable', result.crcbyweight, 'item_name', 'weight', false);
					renderTwoCol('CRCItemByQtyTable', result.crcbyqty, 'item_name', 'qty', false);
					renderTwoCol('HRSItemByWeightTable', result.hrsbyweight, 'item_name', 'weight', false);
					renderTwoCol('HRSItemByQtyTable', result.hrsbyqty, 'item_name', 'qty', false);
					renderTwoCol('COSMOItemByWeightTable', result.cosmobyweight, 'item_name', 'weight', false);
					renderTwoCol('COSMOItemByQtyTable', result.cosmobyqty, 'item_name', 'qty', false);
					renderTwoCol('ECOItemByWeightTable', result.ecobyweight, 'item_name', 'weight', false);
					renderTwoCol('ECOItemByQtyTable', result.ecobyqty, 'item_name', 'qty', false);
				},
				error: function () {
					showError(ids, 'Error loading Item Of The Month data');
				}
			});
		}

		// Annual table: type, amount, weight + total row + amount in words
		function renderAnnual(id, data, typeKey, amountKey, wordsId) {
			var rows = '', netAmount = 0, totalWeight = 0;

			$.each(data || [], function (index, value) {
				var amount = Math.round(num(value[amountKey]));
				var weight = num(value['total_weight']);
				netAmount += amount;
				totalWeight += weight;
				rows += '<tr>' + td(value[typeKey]) + td(amount ? amount.toFixed(0) : '') + td(weight ? weight.toFixed(2) : '') + '</tr>';
			});

			rows += '<tr><td><strong>Total</strong></td>' +
				'<td class="text-danger"><strong>' + netAmount.toFixed(0) + '</strong></td>' +
				'<td class="text-danger"><strong>' + totalWeight.toFixed(2) + '</strong></td></tr>' +
				'<tr><td colspan="3"><strong><span id="' + wordsId + '" style="color:#17365D; text-decoration: underline; font-size: 20px;"></span></strong></td></tr>';

			$('#' + id).html(rows);
			document.getElementById(wordsId).textContent = numberToWords(netAmount);
		}

		function loadAnnual() {
			var ids = { AnnualSaleTable: 3, AnnualPurTable: 3 };
			showLoading(ids);

			var fromMonth = document.getElementById('filterANNUALFrom').value;
			var toMonth = document.getElementById('filterANNUALTo').value;

			$.ajax({
				type: "GET",
				url: '/dashboard-tabs/annual',
				data: { from: fromMonth, to: toMonth },
				success: function (result) {
					renderAnnual('AnnualSaleTable', result['annual_sale'], 'sale_type', 'total_dr_amount', 'numberInWordsSale');
					renderAnnual('AnnualPurTable', result['annual_pur'], 'pur_type', 'total_cr_amount', 'numberInWords');
				},
				error: function () {
					showError(ids, 'Error loading Annual data');
				}
			});
		}

		function voucherLink(id, text) {
			return '<td><a href="/vouchers2/edit/' + encodeURIComponent(id || '') + '" target="_blank">' + esc(text) + '</a></td>';
		}

		function loadUnadjustedVouchers() {
			var ids = {
				UVSaleTable: 8, UVPurTable: 8, WrongSaleTable: 3, WrongPurTable: 3,
				EditedSaleACTable: 4, EditedPurACTable: 4, WrongSaleACTable: 3, WrongPurACTable: 3
			};
			showLoading(ids);

			$.ajax({
				type: "GET",
				url: '/dashboard-tabs/uv',
				success: function (result) {
					// Unadjusted Sales Ageing (credit side)
					renderRows('UVSaleTable', result['unadjusted_sales_ageing_jv2'], 8, function (v) {
						return '<tr>' + voucherLink(v['jv2_id'], (v['prefix'] || '') + (v['jv2_id'] || '')) +
							td(fmtDate(v['jv_date'], 'D-M-YYYY')) + td(v['ac_name']) + td(v['SumCredit']) +
							td(v['pur_age_amount']) + td(v['remaining_amount']) + td(v['rtn_amount']) + td(v['remaining_amount_after_rtn']) + '</tr>';
					});

					// Unadjusted Purchase Ageing (debit side)
					renderRows('UVPurTable', result['unadjusted_purchase_ageing_jv2'], 8, function (v) {
						return '<tr>' + voucherLink(v['jv2_id'], (v['prefix'] || '') + (v['jv2_id'] || '')) +
							td(fmtDate(v['jv_date'], 'D-M-YYYY')) + td(v['ac_name']) + td(v['SumDebit']) +
							td(v['pur_age_amount']) + td(v['remaining_amount']) + td(v['rtn_amount']) + td(v['remaining_amount_after_rtn']) + '</tr>';
					});

					// Deleted Sales Ageing
					renderRows('WrongSaleTable', result['sales_ageing'], 3, function (v) {
						return '<tr>' + voucherLink(v['jv2_id'], v['jv2_id']) +
							td(words(v['sales_prefix'], v['sales_id'])) + td(v['ac_name']) + '</tr>';
					});

					// Deleted Purchase Ageing
					renderRows('WrongPurTable', result['purchase_ageing'], 3, function (v) {
						return '<tr>' + voucherLink(v['jv2_id'], v['jv2_id']) +
							td(words(v['sales_prefix'], v['sales_id'])) + td(v['ac_name']) + '</tr>';
					});

					// Edited Sale
					renderRows('EditedSaleACTable', result['editedsale'], 4, function (v) {
						return '<tr>' + td(fmtDate(v['bill_date'], 'D-M-YYYY')) +
							td((v['sale_prefix'] || '') + (v['Sal_inv_no'] || '')) + td(v['ac_nam']) + td(v['remaining_amount']) + '</tr>';
					});

					// Edited Purchase
					renderRows('EditedPurACTable', result['editedpur'], 4, function (v) {
						return '<tr>' + td(fmtDate(v['bill_date'], 'D-M-YYYY')) +
							td((v['sale_prefix'] || '') + (v['Sal_inv_no'] || '')) + td(v['ac_nam']) + td(v['remaining_amount']) + '</tr>';
					});

					// Wrong account in Sale Ageing
					renderRows('WrongSaleACTable', result['vw_sale_lager_ageing_mismatch'], 3, function (v) {
						return '<tr>' + voucherLink(v['jv2_id'], v['jv2_id']) + td(v['acc2']) + td(v['acc1']) + '</tr>';
					});

					// Wrong account in Purchase Ageing
					renderRows('WrongPurACTable', result['vw_purchase_lager_ageing_mismatch'], 3, function (v) {
						return '<tr>' + voucherLink(v['jv2_id'], v['jv2_id']) + td(v['acc2']) + td(v['acc1']) + '</tr>';
					});
				},
				error: function () {
					showError(ids, 'Error loading UV data');
				}
			});
		}

		function overDaysRow(v) {
			return '<tr>' + td(v['ac_name']) + td(words(v['sale_prefix'], v['Sal_inv_no'])) + td(fmtDate(v['bill_date'])) +
				td(amountOrBlank(v['bill_amount'])) + td(amountOrBlank(v['ttl_jv_amt'])) + td(amountOrBlank(v['remaining_amount'])) +
				td(v['days_cross']) + '</tr>';
		}

		function loadOverDays() {
			var ids = { ODSalesInvTable: 7, ODPurInvTable: 7 };
			showLoading(ids);

			$.ajax({
				type: "GET",
				url: '/dashboard-tabs/over-days',
				success: function (result) {
					renderRows('ODSalesInvTable', result['dash_over_days_sales'], 7, overDaysRow);
					renderRows('ODPurInvTable', result['dash_over_days_pur'], 7, overDaysRow);
				},
				error: function () {
					showError(ids, 'Error loading Over Days data');
				}
			});
		}

		function overDuesRow(v) {
			return '<tr>' + td(v['ac_name']) + td(amountOrBlank(v['credit_limit'])) + td(amountOrBlank(v['Bal'])) + td(amountOrBlank(v['over_dues'])) + '</tr>';
		}

		function loadOverDues() {
			var ids = { ODRecvAccTable: 4, ODPayAccTable: 4 };
			showLoading(ids);

			$.ajax({
				type: "GET",
				url: '/dashboard-tabs/over-dues',
				success: function (result) {
					renderRows('ODRecvAccTable', result['dash_over_dues_recv'], 4, overDuesRow);
					renderRows('ODPayAccTable', result['dash_over_dues_pay'], 4, overDuesRow);
				},
				error: function () {
					showError(ids, 'Error loading Over Dues data');
				}
			});
		}

		function pdcRow(v) {
			return '<tr>' + td(words(v['prefix'], v['pdc_id'])) + td(fmtDate(v['chqdate'])) + td(v['ac_name']) +
				td(words(v['remarks'], v['bankname'], v['instrumentnumber'])) + td(amountOrBlank(v['amount'])) + '</tr>';
		}

		function loadPDC() {
			var ids = { RecPDCTable: 5, PaidPDCTable: 5 };
			showLoading(ids);

			$.ajax({
				type: "GET",
				url: '/dashboard-tabs/pdc',
				success: function (result) {
					renderRows('RecPDCTable', result['dash_pdc_recv'], 5, pdcRow);
					renderRows('PaidPDCTable', result['dash_pdc_pay'], 5, pdcRow);
				},
				error: function () {
					showError(ids, 'Error loading PDC data');
				}
			});
		}

		var tabLoaders = {
			'#PENDING_INVOICES': loadPendingInvoices,
			'#BILL_NOT_RECVD': loadBillNotReceived,
			'#HR': loadHR,
			'#IIL': loadIIL,
			'#GARDER': loadGirder,
			'#ITEM_OF_MONTH': loadItemOfMonth,
			'#ANNUAL': loadAnnual,
			'#UV': loadUnadjustedVouchers,
			'#OVER_DAYS': loadOverDays,
			'#OVER_DUES': loadOverDues,
			'#PDC': loadPDC
		};

		function tabChanged(tabId) {
			if (tabLoaders[tabId]) {
				tabLoaders[tabId]();
			}
		}

		document.querySelectorAll('.nav-link-dashboard-tab').forEach(function (tabLink) {
			tabLink.addEventListener('click', function () {
				tabChanged(this.getAttribute('data-bs-target'));
			});
		});

		// Re-load the tab that is open now (used by the month filters)
		function getTabData() {
			var activeTabLink = document.querySelector('.nav-link-dashboard-tab.active');
			if (activeTabLink) {
				activeTabLink.click();
			}
		}

		/* =========================================================
		   Petty cash
		   ========================================================= */
		function getPettyCash() {
			var accountId = $('#petty_cash_account_name').val();

			if (!accountId) {
				$('#PettyCashTable').html('');
				$('#pettyCashBalance').text('0');
				return;
			}

			$.ajax({
				type: "GET",
				url: '/dashboard-tabs/petty-cash',
				data: { account_id: accountId },
				beforeSend: function () {
					$('#PettyCashTable').html(loadingRow(5));
				},
				success: function (result) {
					var rows = '';
					var totalDebit = 0;
					var totalCredit = 0;

					$.each(result['petty_cash'] || [], function (index, value) {
						var debit = num(value['debit']);
						var credit = num(value['credit']);

						totalDebit += debit;
						totalCredit += credit;

						rows += '<tr>' +
							td(fmtDate(value['date'])) +
							td(value['detail']) +
							td(debit.toFixed(0)) +
							td(credit.toFixed(0)) +
							'<td><a href="#UpdatePettyCash" class="js-edit-petty" data-id="' + esc(value['id']) + '">' +
							'<i class="fas fa-pencil-alt text-success"></i></a></td>' +
							'</tr>';
					});

					$('#pettyCashBalance').text((totalDebit - totalCredit).toLocaleString('en-US', { minimumFractionDigits: 0 }));
					$('#PettyCashTable').html(rows || emptyRow(5));
				},
				error: function () {
					$('#PettyCashTable').html(errorRow(5, 'Error loading data'));
				}
			});
		}

		function getPettyCashDetails(id) {
			$.ajax({
				type: "GET",
				url: "/dashboard-tabs/petty-cash/detail",
				data: { id: id },
				success: function (result) {
					$('#update_id').val(result['id']);
					$('#update_id_view').val(result['id']);
					$('#petty_account_name_update').val(result['user_id']).trigger('change');
					$('#user_id_hidden_update').val(result['user_id']);
					$('#update_add').val(result['debit']);
					$('#update_less').val(result['credit']);
					$('#update_date').val(result['date']);
					$('#update_detail').val(result['detail']);
				},
				error: function () {
					alert("Error loading petty cash entry");
				}
			});
		}

		$(document).ready(function () {

			$('#petty_cash_account_name').select2();

			// Load the table for the preselected user (once)
			if ($('#petty_cash_account_name').val()) {
				getPettyCash();
			}

			$('#petty_cash_account_name').on('change', getPettyCash);

			// Keep the hidden user ids in step with the selects
			$('#petty_account_name').on('change', function () {
				$('#user_id_hidden').val($(this).val());
			});
			$(document).on('change', '#petty_account_name_update', function () {
				$('#user_id_hidden_update').val($(this).val());
			});
		});

		// "New Entry": preselect the account shown in the main dropdown (the popup itself is opened by the theme)
		$(document).on('click', '#newPettyEntryBtn', function () {
			var selectedUserId = $('#petty_cash_account_name').val();
			if (selectedUserId) {
				$('#petty_account_name').val(selectedUserId).trigger('change');
				$('#user_id_hidden').val(selectedUserId);
			}
		});

		// Pencil icon in the table: load the entry and open the update popup
		$(document).on('click', '.js-edit-petty', function (e) {
			e.preventDefault();

			getPettyCashDetails($(this).data('id'));

			$.magnificPopup.open({
				items: { src: '#UpdatePettyCash' },
				type: 'inline',
				closeOnBgClick: false,
				enableEscapeKey: false,
				showCloseBtn: true
			});
		});

		function submitPettyForm(form, fallbackError, onSuccess) {
			var $btn = $(form).find('button[type="submit"]');
			$btn.prop('disabled', true);

			$.ajax({
				url: $(form).attr('action'),
				type: "POST",
				data: $(form).serialize(),
				success: function (response) {
					if (response && response.status === 'success') {
						$.magnificPopup.close();
						getPettyCash();
						if (onSuccess) onSuccess();
					} else {
						alert((response && response.message) || fallbackError);
					}
				},
				error: function (xhr) {
					alert((xhr.responseJSON && xhr.responseJSON.message) || fallbackError);
				},
				complete: function () {
					$btn.prop('disabled', false);
				}
			});
		}

		$('#pettyCashForm').on('submit', function (e) {
			e.preventDefault();
			submitPettyForm(this, 'Error saving data', function () {
				$('#pettyCashForm')[0].reset();
				// keep the selected account for the next entry
				$('#user_id_hidden').val($('#petty_cash_account_name').val());
			});
		});

		$('#updatePettyCashForm').on('submit', function (e) {
			e.preventDefault();
			submitPettyForm(this, 'Error updating data');
		});

	</script>
	</body>
</html>