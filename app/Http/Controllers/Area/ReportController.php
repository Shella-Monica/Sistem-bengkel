<?php

namespace App\Http\Controllers\Area;

use App\Http\Controllers\Controller;
use App\Models\ItemPurchase;
use App\Models\ListTransaction;
use App\Models\MechanicTransaction;
use App\Models\Purchase;
use App\Models\Transaction;
use App\Models\Mechanic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Crypt;


use Yajra\DataTables\Facades\DataTables;

class ReportController extends Controller
{
    protected $folder = 'area.report.';
    protected $page = 'report';
    protected $title = 'Laporan';

    public function index()
    {
        $data['web'] = [
            'title' => $this->title,
            'page' => $this->page
        ];

        $date_start = request()->get('date_start', date('Y-m-01'));
        $date_end = request()->get('date_end', date('Y-m-t'));

        if (request()->has('date_start') && request()->has('date_end')) {
            $date_start = request()->date_start;
            $date_end = request()->date_end;
        }
        //$totals = collect();
        //$now = date('Y');
        //for ($i = firstYear(); $i <= $now; $i++) {
            // Menentukan awal dan akhir tahun untuk parameter fungsi
          //  $startOfYear = "$i-01-01";  // 1 Januari tahun saat ini dalam loop
            //$endOfYear = "$i-12-31";    // 31 Desember tahun saat ini dalam loop

            // Memanggil fungsi statisticRecap dengan dua parameter
            //$statistic[$i] = $this->statisticRecap($date_start, $date_end);
          
        //}
        $data['date_start'] = $date_start;
        $data['date_end'] = $date_end;

        $data['recap'] = $this->statisticRecap($date_start, $date_end);

      $currentYear = date('Y', strtotime($date_start));
       //$startOfYear = "$currentYear-08-01";
        //$endOfYear = "$currentYear-08-25";
       $data['statistic'][$currentYear] = $this->statisticRecap($date_start, $date_end);

        //$data['totals'] = $totals;

        $data['transactions'] = Transaction::whereBetween('created_at', [$date_start, $date_end])->get();
        return view($this->folder . 'index', $data);
    }


    function statisticRecap($start, $end)
    {
        $statistic = [];
        // Query untuk filter jumlah transaksi
        $transactionQuery = Transaction::whereDate('created_at', '>=', $start)->whereDate('created_at', '<=', $end);
        $transaction = $transactionQuery->count();

        // Query untuk total pendapatan
       // $listTransactionQuery = Transaction::selectRaw('SUM(price_total)  as total_selling_price, COUNT(*)as total_list_transaction')
         //   ->whereDate('created_at', '>=', $start)->whereDate('created_at', '<=', $end);
        //$list_transaction = $listTransactionQuery->get();
        //$transaction_total = $list_transaction[0]->total_selling_price??0;

        $transaction_total = Transaction::whereDate('created_at', '>=',$start)
        ->whereDate('created_at', '<=',$end)
        ->sum('price_total');

        $salary_total = Mechanic::sum('salary');


        // Query untuk filter jumlah pembelian
        $purchaseQuery = Purchase::whereDate('date', '>=', $start)->whereDate('date', '<=', $end);
        $purchase = $purchaseQuery->count();

        // Query untuk total pembelian barang
        $itemPurchaseQuery = ItemPurchase::selectRaw('SUM(price*qty) as total_price, COUNT(*) as total_list_purchase')
            ->join('purchases', 'item_purchases.purchase_id', '=', 'purchases.id')
            ->whereDate('date', '>=', $start)->whereDate('date', '<=', $end);
        $item_purchase = $itemPurchaseQuery->get();
        $purchase_total = $item_purchase[0]->total_price ??0;

       //query total
       $purchase_total = ItemPurchase::join('purchases', 'item_purchases.purchase_id', '=', 'purchases.id')
        ->whereDate('purchases.date', '>=', $start)
        ->whereDate('purchases.date', '<=', $end)
        ->select(DB::raw('SUM(item_purchases.price * item_purchases.qty) as total_price'))
        ->value('total_price') ?? 0;
        
       

        $bonusQuery = Purchase::whereDate('date', '>=', $start)->whereDate('date', '<=', $end);
        $purchase = $purchaseQuery->count();

      

        //hitung total kontribusi barang semua mekanik
        $totalkontribusibarang = DB::table('list_transactions')
        ->where('type', 'item')
        ->whereDate('created_at', [$start, $end])
        ->whereNotNull('mechanic_id')
        ->select(DB::raw('SUM((selling_price - capital_price) * qty) as total_kontribusi_barang'))
        ->value('total_kontribusi_barang');

        //hitung total kontribusi jasa semua mekanik
         $totalkontribusijasa = DB::table('list_transactions')
        ->where('type', 'service')
        ->whereDate('created_at', [$start, $end])
        ->whereNotNull('mechanic_id')
        ->select(DB::raw('SUM(selling_price  * qty) as total_kontribusi_jasa'))
        ->value('total_kontribusi_jasa');

       
        $kontribusiBarang = DB::table('list_transactions')
        ->join('mechanics', 'list_transactions.mechanic_id', '=', 'mechanics.id')
        ->select('mechanic_id','mechanics.mechanic_name', DB::raw('SUM((selling_price - capital_price) * qty) as kontribusi_barang'))
        ->where('type', 'item')
        ->whereDate('list_transactions.created_at', '>=',$start)
        ->whereDate('list_transactions.created_at', '<=',$end)
        ->whereNotNull('mechanic_id')
        ->groupBy('mechanic_id','mechanics.mechanic_name')
        ->get();
        //hitung kontribusi jasa per mekanik
        $kontribusiJasa = DB::table('list_transactions')
        ->join('mechanics', 'list_transactions.mechanic_id', '=', 'mechanics.id')
        ->select('mechanic_id','mechanics.mechanic_name', DB::raw('SUM(selling_price  * qty) as kontribusi_jasa'))
        ->where('type', 'service')
        ->whereDate('list_transactions.created_at', '>=',$start)
        ->whereDate('list_transactions.created_at', '<=',$end)
        ->whereNotNull('mechanic_id')
        ->groupBy('mechanic_id','mechanics.mechanic_name')
        ->get();

       
        //total penjualan barang dengan harga jual
        $totalItemSales = DB::table('list_transactions')
        ->where('type', 'item')
        ->whereDate('created_at', '>=',$start)
        ->whereDate('created_at', '<=',$end)
        ->sum(DB::raw('qty * selling_price'));

        //total penjualan barang dengan harga modal
        $totalItemcapital = DB::table('list_transactions')
        ->where('type', 'item')
         ->whereDate('created_at', '>=',$start)
        ->whereDate('created_at', '<=',$end)
        ->sum(DB::raw('qty * capital_price'));

        //total penjualan jasa
         $totalServiceSales = DB::table('list_transactions')
        ->where('type', 'service')
         ->whereDate('created_at', '>=',$start)
        ->whereDate('created_at', '<=',$end)
        ->sum(DB::raw('qty * selling_price'));

       // $gross_profit = $totalItemSales - $purchase_total;
        $capitalitem = $totalItemSales - $totalItemcapital;

        //bonus
        $bonusItem = $capitalitem * 0.10;//3000
        $bonusService = $totalServiceSales * 0.15;//0
        $itembonus = $bonusItem + $bonusService;//3000
        $netProfit = $totalServiceSales + $capitalitem ;//30.000
        $targetBonus = $netProfit * 0.25;//7500

       $scalingFactor = ($itembonus > 0) ? ($targetBonus / $itembonus) : 1;


   

        // Mengisi array statistic dengan nilai yang sudah diambil
       
        $statistic['transaction'] = $transaction ?? 0;//jumlah transaksi
        $statistic['transaction_total_list'] = $list_transaction[0]->total_list_transaction ?? 0;
        $statistic['transaction_total_price'] = $transaction_total;
        $statistic['transaction_total_capital'] = $list_transaction[0]->total_capital_price ?? 0;
        $statistic['purchase'] = $purchase ?? 0;
        $statistic['total_salary'] = $salary_total;
        $statistic['purchase_total_list'] = $item_purchase[0]->total_list_purchase ?? 0;
        $statistic['purchase_total_price'] = $purchase_total;  
        $statistic['total_item_sales'] = $totalItemSales;
        $statistic['total_service_sales'] = $totalServiceSales;
        $statistic['item_bonus'] = $bonusItem;
        $statistic['service_bonus']= $bonusService;
        $statistic['capital_item'] = $totalItemSales - $totalItemcapital;//untung dari penjualan barang
        $statistic['bonus_total'] = $itembonus; //total bonus
        //$statistic['gross_profit'] = ($statistic['total_item_sales'] ?? 0) - ($statistic['purchase_total_price'] ?? 0) ;//pendapatan bersih penjualan barang
         $statistic['Gross_Profit'] = ($statistic['transaction_total_price'] ?? 0) - ($statistic['purchase_total_price'] ?? 0) - ($statistic['totalAmount'] ?? 0);

        $statistic['target_bonus'] = $targetBonus;
        $statistic['scaling_faktor'] = $scalingFactor;
        $statistic['total_kontribusi_barang'] = $totalkontribusibarang;   
       
     
        foreach ($kontribusiBarang as $row) {
        $bonus_barang = $row->kontribusi_barang * 0.10;
        $statistic['kontribusi_barang'][$row->mechanic_id] = $row->kontribusi_barang;  // simpan kontribusi asli
        $statistic['bonus_kontribusi_barang'][$row->mechanic_id] = round($bonus_barang);
        $statistic['mechanic_name'][$row->mechanic_id] = $row->mechanic_name;
    }
         foreach ($kontribusiJasa as $row) {
        $bonus_jasa = $row->kontribusi_jasa * 0.15;
        $statistic['kontribusi_jasa'][$row->mechanic_id] = $row->kontribusi_jasa;  // simpan kontribusi jasa
        $statistic['bonus_kontribusi_jasa'][$row->mechanic_id] = round($bonus_jasa);
        $statistic['mechanic_name'][$row->mechanic_id] = $row->mechanic_name;
    }

        $totalBonusAll = 0;

if (isset($statistic['bonus_kontribusi_barang']) && is_array($statistic['bonus_kontribusi_barang'])) {
    foreach ($statistic['bonus_kontribusi_barang'] as $mechanic_id => $bonus_barang) {
        $bonus_jasa = $statistic['bonus_kontribusi_jasa'][$mechanic_id] ?? 0;
        $totalBonusAll += $bonus_barang + $bonus_jasa;
    }
} else {
   $totalBonusAll = 0;
}


        $statistic['bonus_total'] = $totalBonusAll;


    

      //  foreach ($kontribusiJasa as $row) {
        //    $kontribusi_jasa = (float)$row->kontribusi_jasa;
          //  if ($totalkontribusijasa>0){
            //    $bonus_jasa = $kontribusi_jasa * 0.15;
            //} else{
             //   $bonus_jasa=0;
            //}
        //$statistic['bonus_kontribusi_jasa'][$row->mechanic_id] = round($bonus_jasa,0);
          //   if (!isset($statistic['mechanic_name'][$row->mechanic_id])) {
        //$statistic['mechanic_name'][$row->mechanic_id] = $row->mechanic_name;
    //}
    //}
      
      //  $statistic['total_bonus'] = $bonus_barang + $bonus_jasa;

        return $statistic;
    }

    public function simpanBonus(Request $request)
{
    $statistic = $this->statisticRecap($request->date_start, $request->date_end); // pastikan fungsi ini tersedia
    foreach ($statistic as $year => $data) {
        foreach ($data['bonus_kontribusi_barang'] ?? [] as $mechanicId => $bonusBarang) {
            $bonusJasa = $data['bonus_kontribusi_jasa'][$mechanicId] ?? 0;
            $totalBonus = $bonusBarang + $bonusJasa;

            MechanicTransaction::updateOrCreate(
                [
                    'mechanic_id' => $mechanicId,
                    'month' => Carbon::parse($request->date_start)->startOfMonth()
                ],
                [
                    'bonus_barang' => $bonusBarang,
                    'bonus_jasa' => $bonusJasa,
                    'total_bonus' => $totalBonus
                ]
            );
        }
    }

    return back()->with('success', 'Bonus berhasil disimpan!');
}

 public function detailPurchase($id)
    {
        $id = decryptString($id);
        try {
            $data['purchase'] = Purchase::select('purchases.id',  'date')->findOrFail($id);
        } catch (\Throwable $th) {
            abort(404);
        }

        $data['web'] = [
            'title' => 'Edit ' . $this->title,
            'page' => $this->page
        ];
        return view($this->folder . 'purchase-detail', $data);
    }
    function detailTransaction($id)
    {
        $id = decryptString($id);
        try{
            $data['transaction'] = Transaction::with('mechanic')
            ->select('id','code', 'plate_number','pay','status', 'price_total', 'created_at', 'mechanic_id')
                ->find($id);
              //  ->findOrFail($id);
            $total = ListTransaction::where('transaction_id', $id)->sum(DB::raw('(selling_price * qty)'));
            $data['transaction']->total = $total;
            $data['remainingPayment'] = $data['transaction']->pay- $total;

            $data['mechanic'] = MechanicTransaction::select('mechanic_id', 'mechanic_name')
                ->join('mechanics', 'mechanic_transactions.mechanic_id', '=', 'mechanics.id')
                ->where('transaction_id', $id)
                ->get();

            foreach ($data['mechanic'] as $row) {
                $row->mechanic_id = encryptString($row->mechanic_id);
            }

            $data['web'] = [
                'title' => 'Detail ' . $this->title,
                'page' => $this->page
            ];
          $data['isOwner'] = Auth::user()->role === 26;
        } catch (\Throwable $th) {
            abort(404);
        }
        return view($this->folder . 'transaction-detail', $data);
    }
    function recapTransactionDatatable(Request $request, $start, $end)
    {
        $list = ListTransaction::query()
            ->join('transactions', 'list_transactions.transaction_id', '=', 'transactions.id')
            ->select(
                'transactions.id',
                'transactions.code',
                'transactions.created_at',
                'transactions.plate_number',
                'transactions.price_total',
                'transactions.pay',
                DB::raw('GROUP_CONCAT(list_transactions.qty SEPARATOR ", ") as quantities'),
                DB::raw('GROUP_CONCAT(list_transactions.selling_price SEPARATOR ", ") as prices')
            )
            ->whereDate('transactions.created_at', '>=', $start)
            ->whereDate('transactions.created_at', '<=', $end)
            ->groupBy(
                'transactions.id',
                'transactions.code',
                'transactions.created_at',
                'transactions.plate_number',
                'transactions.pay'
            ); // Menambahkan GROUP BY untuk semua kolom transaksi
            
        $datatable = DataTables::eloquent($list)
            ->editColumn('id', function ($list) {
                // Enkripsi ID transaksi sebelum dikirim ke DataTable
                return encryptString($list->id);
            })
            ->editColumn('transactions.created_at', function ($list) {
                return dateTimeFormatter($list->created_at); // Menggunakan fungsi custom untuk memformat tanggal
            })
            ->addColumn('date', function ($list) {
            return $list->created_at->format('d F Y'); // ini untuk RowGroup
            })
            ->addIndexColumn() // Menambahkan nomor indeks untuk setiap baris tabel
            ->make(true); // Menghasilkan output DataTables dalam format JSON

        return $datatable;
    }


    function recapPurchaseDatatable(Request $request, $start, $end)
    {

        // Mulai query
        $query = ItemPurchase::select(
            'purchases.id',
            'purchases.date',
            'item_purchases.price',
            'item_purchases.qty',
            'items.item_name',
            'items.brand'
        )
            ->join('purchases', 'item_purchases.purchase_id', '=', 'purchases.id')
            ->join('items', 'item_purchases.item_id', '=', 'items.id')
            ->whereDate('purchases.date', '>=', $start)
            ->whereDate('purchases.date', '<=', $end);


        // Ambil data dan format untuk DataTables
        $datatable = DataTables::eloquent($query)
            ->editColumn('id', function ($query) {
                // Enkripsi ID transaksi sebelum dikirim ke DataTable
                return encryptString($query->id);
            })
            ->editColumn('date', function ($item) {
                return dateFormatter($item->date);
            })
            ->addIndexColumn()
            ->make(true);

        return $datatable;
    }

function recapsalaryDatatable(Request $request)
{
    $salary = Mechanic::select('mechanic_name', 'salary');
    
    $datatable = DataTables::eloquent($salary)
        ->addIndexColumn()
        ->make(true);

    return $datatable;
}


    public function filterReport(Request $request)
    {
        $startDate = $request->input('startDate');
        $endDate = $request->input('endDate');

        // Query untuk setiap tabel
        $transactions = DB::table('transactions')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $purchases = DB::table('purchases')
            ->whereBetween('date', [$startDate, $endDate])
            ->get();

      
        $mechanic_transactions = DB::table('mechanic_transactions')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        // Mengembalikan data untuk ditampilkan
        return view('report.report_section', [
            'transaction' => $transactions,
            'purchases' => $purchases,
            'mechanic_transactions' => $mechanic_transactions
        ]);
    }
}
