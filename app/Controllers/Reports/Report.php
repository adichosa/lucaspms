<?php
namespace App\Controllers\Reports;

use App\Controllers\BaseController;
use Dompdf\Dompdf;
use Dompdf\Options;
use App\Models\rsModel;
use App\Models\rsdetailModel;
use App\Models\WrsModel;
use App\Models\WrsdetailModel;
use App\Models\UserModel;
use App\Models\SupplierModel;
use App\Models\projectModel;
use App\Models\itemModel;
use App\Models\UnitModel;
use App\Models\poModel;
use App\Models\rirModel;
use App\Models\rirdetailModel;
use App\Models\joModel;
use App\Models\jodetailModel;
use App\Models\podetailModel;
use App\Models\categoryModel;
use App\Models\equipmentModel;
use App\Models\equipmentoperatorModel;
use App\Models\LaborPakyawanModel;
use App\Models\LaborPakyawanAccomplishmentModel;
use App\Models\LaborPakyawanDailyAllowanceModel;

class Report extends BaseController
{
    protected $rsModel;
    protected $rsdetailModel;
    protected $wrsModel;
    protected $wrsdetailModel;
    protected $userModel;
    protected $supplierModel;
    protected $projectModel;
    protected $itemModel;
    protected $unitModel;
    protected $poModel;
    protected $rirModel;
    protected $rirdetailModel;
    protected $podetailModel;
    protected $categoryModel;
    protected $joModel;
    protected $jodetailModel;
    protected $equipmentModel;
    protected $equipmentoperatorModel;
    protected $laborpakyawanModel;
    protected $laborpakyawandailyallowanceModel;
    protected $laborpakyawanaccomplishmentModel;


    public function __construct()
    {       
        $this->rsModel = new rsModel();
        $this->rsdetailModel = new rsdetailModel();
        $this->wrsModel = new WrsModel();
        $this->wrsdetailModel = new WrsdetailModel();
        $this->userModel = new UserModel();
        $this->supplierModel = new SupplierModel();
        $this->projectModel = new projectModel;
        $this->itemModel = new itemModel;
        $this->unitModel = new UnitModel;
        $this->poModel = new poModel;
        $this->rirModel = new rirModel;
        $this->rirdetailModel = new rirdetailModel;
        $this->podetailModel = new podetailModel;
        $this->categoryModel = new categoryModel;
        $this->joModel = new joModel;
        $this->jodetailModel = new jodetailModel;
        $this->equipmentModel = new equipmentModel;
        $this->equipmentoperatorModel = new equipmentoperatorModel;
        $this->laborpakyawanModel = new LaborPakyawanModel;
        $this->laborpakyawandailyallowanceModel = new LaborPakyawanDailyAllowanceModel;
        $this->laborpakyawanaccomplishmentModel = new LaborPakyawanAccomplishmentModel;
    }

    

    
    public function jo($id)
    {
        // Resolve active tenant
        $tenantId = (int) session()->get('is_super_admin') === 1
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setStatusCode(403)->setBody('Invalid tenant context.');
        }

        // Verify JO belongs to the active tenant
        $jo = $this->joModel
            ->where('tenant_id', $tenantId)
            ->find($id);

        if (!$jo) {
            return $this->response->setStatusCode(404)->setBody('Job Order not found.');
        }

        // Helper for tenant-scoped user lookup
        $findTenantUser = function ($userId) use ($tenantId) {
            if (empty($userId)) {
                return null;
            }

            return $this->userModel
                ->where('tenant_id', $tenantId)
                ->find($userId);
        };

        // Inspector and conductor
        $jo['inspected_by'] = $findTenantUser($jo['inspected_by']);
        $jo['conducted_by'] = $findTenantUser($jo['conducted_by']);

        if ($jo['inspected_by']) {
            $jo['inspected_by']['formatted_name'] =
                formatEmployeeName($jo['inspected_by']);
        }

        if ($jo['conducted_by']) {
            $jo['conducted_by']['formatted_name'] =
                formatEmployeeName($jo['conducted_by']);
        }

        // Project
        $jo['project'] = $this->projectModel
            ->where('tenant_id', $tenantId)
            ->find($jo['project_id']);

        // JO details
        $jo['detail'] = $this->jodetailModel
            ->where('tenant_id', $tenantId)
            ->where('jo_id', $id)
            ->findAll();

        // Equipment
        $jo['equipment'] = $this->equipmentModel
            ->where('tenant_id', $tenantId)
            ->find($jo['equipment_id']);

        // Driver
        $jo['driver'] = $this->equipmentoperatorModel
            ->where('tenant_id', $tenantId)
            ->find($jo['driver_id']);

        // Project engineer
        $jo['project_engineer'] =
            $findTenantUser($jo['project_engineer_id']);

        // Trial run
        $trialRun = !empty($jo['trial_run'])
            ? unserialize($jo['trial_run'], ['allowed_classes' => false])
            : [];

        $jo['trial_run'] = is_array($trialRun) ? $trialRun : [];

        $jo['trial_run']['conducted_by'] =
            $findTenantUser($jo['trial_run']['conducted_by'] ?? null);

        $jo['trial_run']['inspected_by'] =
            $findTenantUser($jo['trial_run']['inspected_by'] ?? null);

        if ($jo['trial_run']['conducted_by']) {
            $jo['trial_run']['conducted_by']['formatted_name'] =
                formatEmployeeName($jo['trial_run']['conducted_by']);
        }

        if ($jo['trial_run']['inspected_by']) {
            $jo['trial_run']['inspected_by']['formatted_name'] =
                formatEmployeeName($jo['trial_run']['inspected_by']);
        }

        // Load tenant-scoped items for JO details
        foreach ($jo['detail'] as $key => $value) {
            $jo['detail'][$key]['item'] = $this->itemModel
                ->where('tenant_id', $tenantId)
                ->find($value['item_id']);
        }

        $base64 = $this->tenantLetterhead($tenantId);

        // Report data
        $data = [
            "title" => "Job Order",
            "logo"  => $base64,
            "jo"    => $jo,
        ];

        $html = view('reports/jo', $data);

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        if (ob_get_length()) {
            ob_end_clean();
        }

        $pdf = $dompdf->output();

        if (ob_get_length()) {
            ob_end_clean();
        }

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="jo.pdf"')
            ->setBody($pdf);
    }


    // public function rs($id)
    // {
    //     $image_path = "file://" . FCPATH . 'public/images/letter-head.png';
        
    //     $type = pathinfo($image_path, PATHINFO_EXTENSION);
    //     $data = file_get_contents($image_path);
    //     $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);

    //     $rs = $this->rsModel->find($id);
        
    //     $rs['requested_by']         =  $this->userModel->find( @$rs['requested_by']);  
    //     if ($rs['requested_by']) $rs['requested_by']['formatted_name']         =  formatEmployeeName($rs['requested_by']);

    //     $rs['prepared_by']          =  $this->userModel->find( @$rs['prepared_by']);  
    //     if ($rs['prepared_by']) $rs['prepared_by']['formatted_name']          = formatEmployeeName($rs['prepared_by']);

    //     $rs['approved_by']          =  $this->userModel->find( @$rs['approved_by']); 
    //     if ($rs['approved_by']) $rs['approved_by']['formatted_name']          = formatEmployeeName($rs['approved_by']);

    //     $rs['project'] = $this->projectModel->find($rs['project_id']);
    //     $rs['detail'] = $this->rsdetailModel->where(['rs_id'=>$id])->findAll();
    //     $rs['pos'] = $this->poModel->where(['rs_id'=>$id])->findAll();
        
    //     $categories=[]; //form category list
    //     foreach ($rs['detail'] as $key => $value) {
    //         $rs['detail'][$key]['item'] = $this->itemModel->find($value['item_id']);

    //         $unit_id=$value['unit_id'];
    //         if ($unit_id==0){
    //             $unit_id = $rs['detail'][$key]['item']['unit_id'];
    //         }
    //         $rs['detail'][$key]['item']['unit'] = $this->unitModel->find($unit_id);
            
    //         // $category = $this->categoryModel->find($rs['detail'][$key]['item']['category_id'])['name'];
    //         $category = !empty($rs['detail'][$key]['item']['category_id'])
    //         ? ($this->categoryModel->find($rs['detail'][$key]['item']['category_id'])['name'] ?? '')
    //         : '';
            
    //         array_push($categories, $category);
    //         $categories = array_unique($categories);

    //         $rs['categories'] = $categories;
    //         $rs['category_list'] = $this->categoryModel->findAll();
    //         foreach ($rs['category_list'] as $key3 => $value3) {
    //             if (in_array($value3['name'],$rs['categories'])){
    //                 $rs['category_list'][$key3]['display'] = true;
    //             }else{
    //                 $rs['category_list'][$key3]['display'] = false;
    //             }
    //         }

            


    //         foreach ($rs['pos'] as $key2 => $value2) {
    //             $res = $this->podetailModel->where(['po_id'=>$value2['id'], 'item_id'=>$value['item_id']])->findAll();
    //             if (!empty($res)){
    //                 $rs['detail'][$key]['po'] = $rs['pos'][$key2];
    //             }
    //         }
    //     }

    //     $rs['e']['name'] = @$this->equipmentModel->find($rs['equipment_id'])['name'];
    //     $rs['e']['plate_no'] = @$this->equipmentModel->find($rs['equipment_id'])['plate_no'];

    //     // dd($rs);

    //     $data = [
    //         "title"     => "REQUISITION SLIP",
    //         "logo"      => $base64,
    //         "rs"        => $rs,
    //     ];

        

    //     $html = view('reports/rs', $data);       

    //     $options = new Options();
    //     $options->set('isRemoteEnabled', true);
    //     $options->set('isHtml5ParserEnabled', true);

    //     $dompdf = new Dompdf($options);
    //     $dompdf->loadHtml($html);

    //     $dompdf->setPaper([0, 0, 612, 396], 'landscape');

    //     $dompdf->render();

    //     if (ob_get_length()) {
    //         ob_end_clean();
    //     }

    //     $pdf = $dompdf->output();

    //     return $this->response
    //         ->setHeader('Content-Type', 'application/pdf')
    //         ->setHeader('Content-Disposition', 'inline; filename="rs.pdf"')
    //         ->setBody($pdf);
    // }


    public function rs($id)
    {
        // Resolve the active tenant
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;

        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Fetch RS and verify tenant ownership
        $rs = $this->rsModel
            ->where('tenant_id', $tenantId)
            ->find($id);

        if (!$rs) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // --------------------------------------------------
        // 1. Fetch related project
        // --------------------------------------------------

        $rs['project'] = [];

        if (!empty($rs['project_id'])) {
            $project = $this->projectModel
                ->where('tenant_id', $tenantId)
                ->find($rs['project_id']);

            $rs['project'] = $project ?: ['code' => ''];
        } else {
            $rs['project'] = ['code' => ''];
        }

        // --------------------------------------------------
        // 2. Fetch employees in one query
        // --------------------------------------------------

        $userIds = array_values(array_unique(array_filter([
            $rs['requested_by'] ?? null,
            $rs['prepared_by'] ?? null,
            $rs['approved_by'] ?? null,
        ])));

        $users = [];

        if (!empty($userIds)) {
            $userRecords = $this->userModel
                ->where('tenant_id', $tenantId)
                ->whereIn('id', $userIds)
                ->findAll();

            foreach ($userRecords as $user) {
                $user['formatted_name'] = formatEmployeeName($user);
                $users[$user['id']] = $user;
            }
        }

        $rs['requested_by'] = $users[$rs['requested_by'] ?? 0] ?? null;
        $rs['prepared_by']  = $users[$rs['prepared_by'] ?? 0] ?? null;
        $rs['approved_by']  = $users[$rs['approved_by'] ?? 0] ?? null;

        // --------------------------------------------------
        // 3. Fetch RS details
        // --------------------------------------------------

        $rs['detail'] = $this->rsdetailModel
            ->where('tenant_id', $tenantId)
            ->where('rs_id', $id)
            ->findAll();

        $itemIds = array_values(array_unique(array_filter(
            array_column($rs['detail'], 'item_id')
        )));

        // --------------------------------------------------
        // 4. Fetch all items in one query
        // --------------------------------------------------

        $items = [];

        if (!empty($itemIds)) {
            $itemRecords = $this->itemModel
                ->where('tenant_id', $tenantId)
                ->whereIn('id', $itemIds)
                ->findAll();

            foreach ($itemRecords as $item) {
                $items[$item['id']] = $item;
            }
        }

        // --------------------------------------------------
        // 5. Fetch all required units in one query
        // --------------------------------------------------

        $unitIds = [];

        foreach ($rs['detail'] as $detail) {
            $item = $items[$detail['item_id']] ?? null;

            if ($item) {
                $unitId = (int) ($detail['unit_id'] ?? 0);

                if ($unitId === 0) {
                    $unitId = (int) ($item['unit_id'] ?? 0);
                }

                if ($unitId > 0) {
                    $unitIds[] = $unitId;
                }
            }
        }

        $unitIds = array_values(array_unique($unitIds));
        $units = [];

        if (!empty($unitIds)) {
            $unitRecords = $this->unitModel
                ->where('tenant_id', $tenantId)
                ->whereIn('id', $unitIds)
                ->findAll();

            foreach ($unitRecords as $unit) {
                $units[$unit['id']] = $unit;
            }
        }

        // --------------------------------------------------
        // 6. Fetch categories once
        // --------------------------------------------------

        $rs['category_list'] = $this->categoryModel
            ->where('tenant_id', $tenantId)
            ->findAll();

        $categoryNames = [];

        foreach ($rs['category_list'] as $category) {
            $categoryNames[$category['id']] = $category['name'];
        }

        $categories = [];

        // --------------------------------------------------
        // 7. Assemble RS details
        // --------------------------------------------------

        foreach ($rs['detail'] as $key => $detail) {

            $item = $items[$detail['item_id']] ?? [];

            $unitId = (int) ($detail['unit_id'] ?? 0);

            if ($unitId === 0) {
                $unitId = (int) ($item['unit_id'] ?? 0);
            }

            $item['unit'] = $units[$unitId] ?? [];

            $rs['detail'][$key]['item'] = $item;
            $rs['detail'][$key]['po'] = null;

            $categoryId = $item['category_id'] ?? null;

            if (!empty($categoryId) && isset($categoryNames[$categoryId])) {
                $categories[] = $categoryNames[$categoryId];
            }
        }

        $categories = array_values(array_unique($categories));

        $rs['categories'] = $categories;

        foreach ($rs['category_list'] as $key => $category) {
            $rs['category_list'][$key]['display'] =
                in_array($category['name'], $categories, true);
        }

        // --------------------------------------------------
        // 8. Fetch POs and their details in batches
        // --------------------------------------------------

        $rs['pos'] = $this->poModel
            ->where('tenant_id', $tenantId)
            ->where('rs_id', $id)
            ->findAll();

        $poIds = array_column($rs['pos'], 'id');

        if (!empty($poIds) && !empty($itemIds)) {

            $poDetails = $this->podetailModel
                ->where('tenant_id', $tenantId)
                ->whereIn('po_id', $poIds)
                ->whereIn('item_id', $itemIds)
                ->findAll();

            // Record which items appear in each PO
            $poItemMatches = [];

            foreach ($poDetails as $poDetail) {
                $poItemMatches[$poDetail['po_id']][$poDetail['item_id']] = true;
            }

            // Preserve original behavior:
            // If an item appears in multiple POs, the last matching PO wins.
            foreach ($rs['detail'] as $key => $detail) {

                foreach ($rs['pos'] as $po) {

                    if (!empty($poItemMatches[$po['id']][$detail['item_id']])) {
                        $rs['detail'][$key]['po'] = $po;
                    }
                }
            }
        }

        // --------------------------------------------------
        // 9. Fetch equipment once
        // --------------------------------------------------

        $equipment = [];

        if (!empty($rs['equipment_id'])) {
            $equipment = $this->equipmentModel
                ->where('tenant_id', $tenantId)
                ->find($rs['equipment_id']) ?? [];
        }

        $rs['e'] = [
            'name'     => $equipment['name'] ?? '',
            'plate_no' => $equipment['plate_no'] ?? '',
        ];

        // --------------------------------------------------
        // 10. Load letterhead
        // --------------------------------------------------

        $base64 = $this->tenantLetterhead($tenantId);

        // --------------------------------------------------
        // 11. Generate PDF
        // --------------------------------------------------

        $data = [
            'title' => 'REQUISITION SLIP',
            'logo'  => $base64,
            'rs'    => $rs,
        ];

        $html = view('reports/rs', $data);

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper([0, 0, 612, 396], 'landscape');
        $dompdf->render();

        if (ob_get_length()) {
            ob_end_clean();
        }

        $pdf = $dompdf->output();

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="rs.pdf"')
            ->setBody($pdf);
    }


    // public function po($po_no)
    // {
    //     $image_path = "file://" . FCPATH . 'public/images/letter-head.png';
        

    //     // Convert image to Base64
    //     $type = pathinfo($image_path, PATHINFO_EXTENSION);
    //     $data = file_get_contents($image_path);
    //     $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        

    //     $pos = $this->poModel->where(['po_no'=>$po_no])->findAll();

    //     // dd($pos);
        
    //     $details=[];
    //     $projects=[];
    //     $categories=[];
    //     $rss=[];
    //     $rss_o=[];

    //     foreach ($pos as $key2 => $po) {
    //         $detail=[]; 
            
    //         $po['supplier'] = $this->supplierModel->find($po['supplier_id']);
    //         $po['prepared_by'] = $this->userModel->find($po['prepared_by']);
    //         $po['prepared_by']['formatted_name'] = formatEmployeeName($po['prepared_by']);            
    //         $po['approved_by'] = $this->userModel->find($po['approved_by']);    
    //         $po['approved_by']['formatted_name'] = formatEmployeeName($po['approved_by']);

    //         // $po['project'] = $this->projectModel->find($po['project_id']);
    //         array_push($projects, $this->poModel->select('projects.code')
    //             ->join('rs','rs.id=po.rs_id', 'RIGHT')
    //             ->join('projects','projects.id=rs.project_id','RIGHT')
    //             ->where(['po.id'=>$po['id']])
    //             ->findAll()[0]['code']);
            
                

    //         $detail = $this->podetailModel->where(['po_id'=>$po['id']])->findAll();
         
        
    //          //form category list
    //         foreach ($detail as $key => $value) {
    //             $detail[$key]['item'] = $this->itemModel->find($value['item_id']);
               
    //             $item= $this->poModel
    //                 ->select("IF(rs_u.id IS NOT NULL AND rs_u.id != '', rs_u.id, units.id) AS unit_id, items.category_id")
    //                 ->distinct()
    //                 ->join('rs','rs.id=po.rs_id','RIGHT')
    //                 ->join('rs_detail','rs_detail.rs_id=rs.id','RIGHT') 
    //                 ->join('items','items.id=rs_detail.item_id','RIGHT')
    //                 ->join('units','units.id=items.unit_id','RIGHT')
    //                 ->join('units rs_u','rs_detail.unit_id=rs_u.id','LEFT')  
    //                 ->where([
    //                     'po.id' => $value['po_id'],
    //                     'rs_detail.item_id' => $value['item_id']
    //                 ])
    //                 ->findAll()[0];

                

    //             $unit_id = $item['unit_id'];
    //             $category_id = $item['category_id'];
                
    //             $detail[$key]['item']['unit'] = $this->unitModel->find($unit_id);
                
    //             // $category = $this->categoryModel->find($category_id)['name'];
    //             $category = $this->categoryModel->find($category_id);
    //             $category = $category['name'] ?? '';
                
    //             array_push($categories, $category);
                

    //             array_push($details, $detail[$key]);

                
                
    //         }
            
    //         array_push($rss, $this->rsModel->find($po['rs_id'])['rs_no']);
    //         array_push($rss_o, $this->rsModel->find($po['rs_id']));
            
    //     }

    //     $categories = array_unique($categories);
    //     $po['categories'] = $categories;
    //     $po['category_list'] = $this->categoryModel->findAll();
    //     foreach ($po['category_list'] as $key3 => $value3) {
    //         if (in_array($value3['name'],$po['categories'])){
    //             $po['category_list'][$key3]['display'] = true;
    //         }else{
    //             $po['category_list'][$key3]['display'] = false;
    //         }
    //     }

       

        
    //     foreach ($rss_o as $key => $value) {
    //         $rss_o[$key]['e']['name'] = @$this->equipmentModel->find($value['equipment_id'])['name'];
    //         $rss_o[$key]['e']['plate_no'] = @$this->equipmentModel->find($value['equipment_id'])['plate_no'];
    //     }

    //     $po['rss_o'] = $rss_o;
    //     $po['project'] = implode(', ', $projects);

    //     $po['detail']=$details;

    //     $po['rs']= implode(', ', $rss);


    //     // dd($po);

    //     $data = [
    //         "title"     => "PURCHASE ORDER",
    //         "logo"      => $base64,
    //         "po"        => $po,
    //     ];

     

    //     $html = view('reports/po', $data);


    //     $options = new Options();
    //     $options->set('isRemoteEnabled', true);
    //     $options->set('isHtml5ParserEnabled', true);

    //     $dompdf = new Dompdf($options);
    //     $dompdf->loadHtml($html);

    //     $dompdf->setPaper([0, 0, 612, 396], 'landscape');

    //     $dompdf->render();

    //     if (ob_get_length()) {
    //         ob_end_clean();
    //     }

    //     $pdf = $dompdf->output();

    //     return $this->response
    //         ->setHeader('Content-Type', 'application/pdf')
    //         ->setHeader('Content-Disposition', 'inline; filename="po.pdf"')
    //         ->setBody($pdf);


        
        
    // }


    public function po($po_no)
    {
        $isSuperAdmin = (int) session()->get('is_super_admin') === 1;
        $tenantId = $isSuperAdmin
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setStatusCode(403)->setBody('Invalid tenant.');
        }

        $base64 = $this->tenantLetterhead($tenantId);

        // Get PO header
        $po = $this->poModel
            ->where('po_no', $po_no)
            ->where('tenant_id', $tenantId)
            ->first();

        if (!$po) {
            return $this->response->setStatusCode(404)->setBody('Purchase Order not found.');
        }

        // Supplier and employees
        $po['supplier'] = $this->supplierModel
            ->where('tenant_id', $tenantId)
            ->find($po['supplier_id']);

        $po['prepared_by'] = $this->userModel->find($po['prepared_by']);

        if ($po['prepared_by']) {
            $po['prepared_by']['formatted_name'] =
                formatEmployeeName($po['prepared_by']);
        }

        $po['approved_by'] = $this->userModel->find($po['approved_by']);

        if ($po['approved_by']) {
            $po['approved_by']['formatted_name'] =
                formatEmployeeName($po['approved_by']);
        }

        // Get all RS linked to this PO
        $rss_o = $this->rsModel
            ->select('rs.*')
            ->join('po_rs', 'po_rs.rs_id = rs.id')
            ->where('po_rs.po_id', $po['id'])
            ->where('po_rs.tenant_id', $tenantId)
            ->where('rs.tenant_id', $tenantId)
            ->orderBy('rs.rs_no', 'ASC')
            ->findAll();

        $details = [];
        $projects = [];
        $categories = [];
        $rss = [];

        foreach ($rss_o as $key => $rs) {

            $rss[] = $rs['rs_no'];

            // Get associated project
            $project = $this->projectModel
                ->where('id', $rs['project_id'])
                ->where('tenant_id', $tenantId)
                ->first();

            if ($project && !empty($project['code'])) {
                $projects[] = $project['code'];
            }

            // Equipment information
            $equipment = null;

            if (!empty($rs['equipment_id'])) {
                $equipment = $this->equipmentModel
                    ->where('tenant_id', $tenantId)
                    ->find($rs['equipment_id']);
            }

            $rss_o[$key]['e'] = [
                'name' => $equipment['name'] ?? '',
                'plate_no' => $equipment['plate_no'] ?? ''
            ];

            // Get PO details belonging to this specific RS
            $rsDetails = $this->podetailModel
                ->where('po_id', $po['id'])
                ->where('rs_id', $rs['id'])
                ->where('tenant_id', $tenantId)
                ->where('is_removed', 0)
                ->findAll();

            foreach ($rsDetails as $detail) {

                // Get item
                $item = $this->itemModel
                    ->where('tenant_id', $tenantId)
                    ->find($detail['item_id']);

                if (!$item) {
                    continue;
                }

                // Get the exact RS detail for this item and RS
                $rsDetail = $this->rsdetailModel
                    ->where('rs_id', $rs['id'])
                    ->where('item_id', $detail['item_id'])
                    ->where('tenant_id', $tenantId)
                    ->first();

                // Determine unit: RS detail unit first, item unit as fallback
                $unitId = !empty($rsDetail['unit_id'])
                    ? $rsDetail['unit_id']
                    : $item['unit_id'];

                $item['unit'] = $this->unitModel
                    ->where('tenant_id', $tenantId)
                    ->find($unitId);

                // Category
                $category = $this->categoryModel
                    ->where('tenant_id', $tenantId)
                    ->find($item['category_id']);

                $categoryName = $category['name'] ?? '';

                $categories[] = $categoryName;

                $detail['item'] = $item;
                $detail['category'] = $categoryName;
                $detail['rs_no'] = $rs['rs_no'];

                $details[] = $detail;
            }
        }

        // Unique categories
        $categories = array_values(array_unique($categories));

        $po['categories'] = $categories;

        $po['category_list'] = $this->categoryModel
            ->where('tenant_id', $tenantId)
            ->findAll();

        foreach ($po['category_list'] as $key => $category) {
            $po['category_list'][$key]['display'] =
                in_array($category['name'], $categories);
        }

        // Final report data
        $po['rss_o'] = $rss_o;
        $po['project'] = implode(', ', array_unique($projects));
        $po['detail'] = $details;
        $po['rs'] = implode(', ', $rss);

        $data = [
            'title' => 'PURCHASE ORDER',
            'logo'  => $base64,
            'po'    => $po,
        ];

        $html = view('reports/po', $data);

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);

        $dompdf->setPaper([0, 0, 612, 396], 'landscape');

        $dompdf->render();

        if (ob_get_length()) {
            ob_end_clean();
        }

        $pdf = $dompdf->output();

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="po.pdf"')
            ->setBody($pdf);
    }


    public function rir($control_no)
    {
        $tenantId = (int) session()->get('is_super_admin') === 1
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');
        if ($tenantId <= 0) {
            return $this->response->setStatusCode(403)->setBody('Invalid tenant context.');
        }

        $db = \Config\Database::connect();
        $rirs = $db->table('rir')
            ->where('control_no', $control_no)
            ->where('tenant_id', $tenantId)
            ->orderBy('id', 'ASC')
            ->get()->getResultArray();

        if (!$rirs) {
            return $this->response->setStatusCode(404)->setBody('RIR not found.');
        }

        try {
            $base64 = $this->tenantLetterhead($tenantId);
        } catch (\Throwable $exception) {
            log_message('warning', 'RIR report letterhead unavailable for tenant {tenant}: {message}', [
                'tenant' => $tenantId,
                'message' => $exception->getMessage(),
            ]);
            $base64 = '';
        }

        // Keep the shared form metadata from a stable row; aggregate values that
        // can legitimately vary across RIR rows sharing the control number.
        $rir = $rirs[0];
        $details = [];
        $suppliers = $projects = $rss = $rssDates = $pos = $poDates = [];
        $receivedDates = $deliveryReceipts = $inspectors = $approvers = [];

        foreach ($rirs as $entry) {
            $receivedDates[] = $this->formatRirDate($entry['date_received'] ?? null);
            $deliveryReceipts[] = $entry['dr_no'] ?? null;

            $related = $db->table('po')
                ->select('po.po_no, po.date AS po_date, suppliers.name AS supplier_name, rs.rs_no, rs.date_requested, projects.code AS project_code')
                ->join('suppliers', 'suppliers.id = po.supplier_id AND suppliers.tenant_id = po.tenant_id', 'left')
                ->join('rs', 'rs.id = po.rs_id AND rs.tenant_id = po.tenant_id', 'left')
                ->join('projects', 'projects.id = rs.project_id AND projects.tenant_id = rs.tenant_id', 'left')
                ->where('po.id', $entry['po_id'])
                ->where('po.tenant_id', $tenantId)
                ->get()->getRowArray();

            if ($related) {
                $suppliers[] = $related['supplier_name'] ?? null;
                $projects[] = $related['project_code'] ?? null;
                $rss[] = $related['rs_no'] ?? null;
                $rssDates[] = $this->formatRirDate($related['date_requested'] ?? null);
                $pos[] = $related['po_no'] ?? null;
                $poDates[] = $this->formatRirDate($related['po_date'] ?? null);
            }

            foreach (['inspected_by' => 'inspectors', 'approved_by' => 'approvers'] as $field => $target) {
                $userId = (int) ($entry[$field] ?? 0);
                if ($userId <= 0) continue;
                $employee = $db->table('users')->where('id', $userId)->where('tenant_id', $tenantId)->get()->getRowArray();
                if ($employee) {
                    if ($target === 'inspectors') $inspectors[] = formatEmployeeName($employee);
                    else $approvers[] = formatEmployeeName($employee);
                }
            }

            $rirDetails = $db->table('rir_detail')
                ->where('rir_id', $entry['id'])
                ->where('tenant_id', $tenantId)
                ->orderBy('id', 'ASC')
                ->get()->getResultArray();

            foreach ($rirDetails as $detail) {
                $item = $db->table('items')
                    ->where('id', $detail['item_id'])
                    ->where('tenant_id', $tenantId)
                    ->get()->getRowArray();
                $detail['item'] = $item ?: ['description' => 'Item unavailable'];
                $details[] = $detail;
            }
        }

        $unique = static fn (array $values): array => array_values(array_unique(array_filter(
            $values,
            static fn ($value): bool => $value !== null && $value !== ''
        )));
        $rir['supplier'] = implode(', ', $unique($suppliers)) ?: '—';
        $rir['project'] = implode(', ', $unique($projects)) ?: '—';
        $rir['rs'] = implode(', ', $unique($rss)) ?: '—';
        $rir['rs_date_display'] = implode(', ', $unique($rssDates)) ?: '—';
        $rir['po'] = implode(', ', $unique($pos)) ?: '—';
        $rir['po_date_display'] = implode(', ', $unique($poDates)) ?: '—';
        $rir['date_received_display'] = implode(', ', $unique($receivedDates)) ?: '—';
        $rir['dr_no'] = implode(', ', $unique($deliveryReceipts)) ?: '—';
        $rir['inspected_by_names'] = implode(', ', $unique($inspectors)) ?: '—';
        $rir['approved_by_names'] = implode(', ', $unique($approvers)) ?: '—';
        $rir['detail'] = $details;

        $rir['effectivity_date_display'] = $this->formatRirDate($rir['effectivity_date'] ?? null) ?: '—';

        $data = [
            "title"     => "Receiving and Inspection Report",
            "logo"      => $base64,
            "rir"        => $rir,
        ];

     

        $html = view('reports/rir', $data);

        
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);

        $dompdf->setPaper([0, 0, 612, 396], 'landscape');

        $dompdf->render();

        if (ob_get_length()) {
            ob_end_clean();
        }

        $pdf = $dompdf->output();

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="rir.pdf"')
            ->setBody($pdf);
        
    }

    private function formatRirDate(?string $date): ?string
    {
        if (!$date) return null;
        $timestamp = strtotime($date);
        return $timestamp === false ? null : date('m/d/Y', $timestamp);
    }

    public function wrs($id)
    {
        $tenantId = (int) session()->get('is_super_admin') === 1
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');
        $base64 = $this->tenantLetterhead($tenantId);

        $wrs = $this->wrsModel->find($id);
        $wrs['requested_by'] = $this->userModel->find($wrs['requested_by']);
        $wrs['prepared_by'] = $this->userModel->find($wrs['prepared_by']);
        $wrs['approved_by'] = $this->userModel->find($wrs['approved_by']);

        if ($wrs['requested_by']) $wrs['requested_by']['formatted_name'] = formatEmployeeName($wrs['requested_by']);
        if ($wrs['prepared_by']) $wrs['prepared_by']['formatted_name'] = formatEmployeeName($wrs['prepared_by']);
        if ($wrs['approved_by']) $wrs['approved_by']['formatted_name'] = formatEmployeeName($wrs['approved_by']);

        
        $wrs['project'] = $this->projectModel->find($wrs['destination_project_id']);
        $wrs['detail'] = $this->wrsdetailModel->where(['wrs_id'=>$id])->findAll();
        // $rs['pos'] = $this->poModel->where(['rs_id'=>$id])->findAll();
        
        // $categories=[]; //form category list
        foreach ($wrs['detail'] as $key => $value) {
            $wrs['detail'][$key]['item'] = $this->itemModel->find($value['item_id']);
        }        

        $data = [
            "title"     => "Withdrawal Request Slip",
            "logo"      => $base64,
            "wrs"        => $wrs,
        ];

        $html = view('reports/wrs', $data);

         $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);

        $dompdf->setPaper([0, 0, 612, 396], 'landscape');

        $dompdf->render();

        if (ob_get_length()) {
            ob_end_clean();
        }

        $pdf = $dompdf->output();

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="wrs.pdf"')
            ->setBody($pdf);
    }

    public function labor($id)
    {
        $tenantId = (int) session()->get('is_super_admin') === 1
            ? (int) session()->get('active_tenant_id')
            : (int) session()->get('tenant_id');

        if ($tenantId <= 0) {
            return $this->response->setStatusCode(403)->setBody('Invalid tenant context.');
        }

        // $image_path = "file://" . FCPATH . 'public/images/letter-head.png';
        
        // $type = pathinfo($image_path, PATHINFO_EXTENSION);
        // $data = file_get_contents($image_path);
        // $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);

        $lp = $this->laborpakyawanModel
            ->where('tenant_id', $tenantId)
            ->find($id);
        if (!$lp) {
            return $this->response->setStatusCode(404)->setBody('Labor entry not found.');
        }

        $lp['daily_allowance'] = $this->laborpakyawandailyallowanceModel
            ->where(['labor_pakyawan_id' => $id, 'tenant_id' => $tenantId])
            ->findAll();
        $lp['accomplishment'] = $this->laborpakyawanaccomplishmentModel
            ->where(['labor_pakyawan_id' => $id, 'tenant_id' => $tenantId])
            ->findAll();
        $lp['project'] = $this->projectModel
            ->where('tenant_id', $tenantId)
            ->find($lp['project_id']);
        $lp['pakyawan_leader'] = !empty($lp['pakyawan_leader_id'])
            ? $this->userModel->where('tenant_id', $tenantId)->find($lp['pakyawan_leader_id'])
            : null;
        // dd($lp);

        

        $data = [
            "title"     => "Daily Allowance",
            // "logo"      => $base64,
            "lp"        => $lp,
        ];

        

        $html = view('reports/labor_daily_allowance', $data);

        $options = new Options();
        $options->set('isRemoteEnabled', true); // optional for URLs

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        if (ob_get_length()) {
            ob_end_clean();
        }

        // ini_set('zlib.output_compression', 'Off');
        // $dompdf->stream("rs.pdf", ["Attachment"=>false]);

        $pdf = $dompdf->output();

        if (ob_get_length()) {
            ob_end_clean();
        }

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="daily_allowance.pdf"')
            ->setBody($pdf);
    }
    private function tenantLetterhead(int $tenantId): string
    {
        $tenant = $tenantId > 0
            ? \Config\Database::connect()->table('tenants')->select('letterhead_path')->where('id', $tenantId)->get()->getRowArray()
            : null;
        $relativePath = $tenant['letterhead_path'] ?? null;
        $imagePath = '';
        if ($relativePath && str_starts_with($relativePath, 'uploads/tenants/')) {
            foreach ([WRITEPATH, FCPATH] as $root) {
                $candidate = rtrim($root, '/\\') . '/' . $relativePath;
                if (is_file($candidate)) {
                    $imagePath = $candidate;
                    break;
                }
            }
        }
        if (!$imagePath || !is_file($imagePath)) {
            foreach ([rtrim(FCPATH, '/\\') . '/images/letter-head.png', rtrim(FCPATH, '/\\') . '/public/images/letter-head.png'] as $fallback) {
                if (is_file($fallback)) { $imagePath = $fallback; break; }
            }
        }
        if (!$imagePath || !is_file($imagePath)) throw new \RuntimeException('Letterhead image not found.');
        $image = @getimagesize($imagePath);
        $mime = $image['mime'] ?? 'image/png';
        return 'data:' . $mime . ';base64,' . base64_encode((string) file_get_contents($imagePath));
    }

}
