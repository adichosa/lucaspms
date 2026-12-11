<?php

namespace App\Models;

use App\Models\AuditableModel;

class StockcardModel extends AuditableModel
{
    protected $table = 'stock_cards';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'document_no','revision_no','effectivity_date','page_no',
        'project_id','item_id','dr_no','invoice_no',
        'po_no','or_no','reorder_point','created_at',
        'tenant_id'
    ];

    // public function search($searchTerm = '',$project_id='')
    // {
    //     if (!empty($searchTerm)  && empty($project_id)) {           

            

    //         return $this->select('
    //                 stock_cards.*,
    //                 projects.code,
    //                 items.description,
                    
    //             ')
    //             ->join('projects', 'projects.id = stock_cards.project_id','RIGHT')
    //             ->join('items', 'items.id = stock_cards.item_id','RIGHT')
    //             ->join('stock_card_detail', 'stock_card_detail.stock_card_id = stock_cards.id','RIGHT')                
    //             ->like('items.description', $searchTerm)
    //             ->orLike('items.name', $searchTerm)
    //             ->groupBy('stock_cards.id')                
    //             ->orderBy('projects.code', 'ASC')
    //             ->orderBy('items.description', 'ASC');
                

    //     }else if (!empty($searchTerm)  && !empty($project_id)){
            
    //         return $this->select('
    //                 stock_cards.*,
    //                 projects.code,
    //                 items.description,
    //             ')
    //             ->join('projects', 'projects.id = stock_cards.project_id')
    //             ->join('items', 'items.id = stock_cards.item_id')
    //             ->join('stock_card_detail', 'stock_card_detail.stock_card_id = stock_cards.id')
    //             ->where('stock_cards.project_id',$project_id)
    //             ->like('items.description', $searchTerm)
    //             ->groupBy('stock_cards.id')
    //             ->orderBy('projects.code', 'ASC')                
    //             ->orderBy('items.description', 'ASC');
    //     }else if (empty($searchTerm)  && !empty($project_id)){
                 
    //         return $this->select('
    //                 stock_cards.*,
    //                 projects.code,
    //                 items.description,
                   
    //             ')
    //             ->join('projects', 'projects.id = stock_cards.project_id')
    //             ->join('items', 'items.id = stock_cards.item_id')
    //             ->join('stock_card_detail', 'stock_card_detail.stock_card_id = stock_cards.id')
    //             ->like('projects.id', $project_id)
    //             ->groupBy('stock_cards.id')
                
    //             ->orderBy('projects.code', 'ASC')
    //             ->orderBy('items.description', 'ASC');            
                
    //     }else{
             

    //         return $this->select('
    //                 stock_cards.*,
    //                 projects.code,
    //                 items.name,
    //                 SUM(stock_card_detail.quantity) AS total_quantity
    //             ')
    //             ->join('projects', 'projects.id = stock_cards.project_id')
    //             ->join('items', 'items.id = stock_cards.item_id')
    //             ->join('stock_card_detail', 'stock_card_detail.stock_card_id = stock_cards.id')
    //             ->like('projects.id', $project_id)
    //             ->groupBy('stock_cards.id')
    //             ->having('total_quantity >', 0)
    //             ->orderBy('projects.code', 'ASC')
    //             ->orderBy('items.description', 'ASC');

    //     }

    //     return $this; // No search term, return all records
    // }

    public function search($searchTerm = '', $project_id = '', $tenantId = null)
    {
        $builder = $this->select('
                stock_cards.*,
                projects.code,
                items.description,
                items.name,
                COALESCE(SUM(stock_card_detail.quantity), 0) AS total_quantity
            ')
            ->join(
                'projects',
                'projects.id = stock_cards.project_id
                AND projects.tenant_id = stock_cards.tenant_id',
                'left'
            )
            ->join(
                'items',
                'items.id = stock_cards.item_id
                AND items.tenant_id = stock_cards.tenant_id',
                'left'
            )
            ->join(
                'stock_card_detail',
                'stock_card_detail.stock_card_id = stock_cards.id
                AND stock_card_detail.tenant_id = stock_cards.tenant_id',
                'left'
            );

        if ($tenantId !== null) {
            $builder->where('stock_cards.tenant_id', $tenantId);
        }

        if (!empty($project_id)) {
            $builder->where('stock_cards.project_id', $project_id);
        }

        if (!empty($searchTerm)) {
            $builder->groupStart()
                ->like('items.description', $searchTerm)
                ->orLike('items.name', $searchTerm)
                ->orLike('projects.code', $searchTerm)
                ->groupEnd();
        }

        $builder->groupBy('stock_cards.id')
            ->orderBy('projects.code', 'ASC')
            ->orderBy('items.description', 'ASC');

        // Preserve existing behavior: only show cards with positive stock
        // when no search term is entered.
        // if (empty($searchTerm)) {
        //     $builder->having('total_quantity >', 0);
        // }

        return $builder;
    }
    
}
