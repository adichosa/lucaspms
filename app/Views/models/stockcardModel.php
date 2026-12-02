<?php

namespace App\Models;

use CodeIgniter\Model;

class StockcardModel extends Model
{
    protected $table = 'stock_cards';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'document_no','revision_no','effectivity_date','page_no',
        'project_id','item_id','dr_no','invoice_no',
        'po_no','or_no','reorder_point','created_at'
    ];

    public function search($searchTerm = '',$project_id='')
    {
        if (!empty($searchTerm)  && empty($project_id)) {           

            // return $this->select('stock_cards.*, projects.code,items.name')
            //     ->join('projects','projects.id=stock_cards.project_id')
            //     ->join('items','items.id=stock_cards.item_id')    
            //     ->orderBy('projects.code','ASC')
            //     ->orderBy('items.name','ASC')                         
            //     ->like('items.name', $searchTerm)
            //     ->like('items.description', $searchTerm);

            return $this->select('
                    stock_cards.*,
                    projects.code,
                    items.description,
                    
                ')
                ->join('projects', 'projects.id = stock_cards.project_id')
                ->join('items', 'items.id = stock_cards.item_id')
                ->join('stock_card_detail', 'stock_card_detail.stock_card_id = stock_cards.id')                
                ->like('items.description', $searchTerm)
                ->orLike('items.name', $searchTerm)
                ->groupBy('stock_cards.id')                
                ->orderBy('projects.code', 'ASC')
                ->orderBy('items.name', 'ASC');
                

        }else if (!empty($searchTerm)  && !empty($project_id)){
            
            return $this->select('
                    stock_cards.*,
                    projects.code,
                    items.description,
                ')
                ->join('projects', 'projects.id = stock_cards.project_id')
                ->join('items', 'items.id = stock_cards.item_id')
                ->join('stock_card_detail', 'stock_card_detail.stock_card_id = stock_cards.id')
                ->where('stock_cards.project_id',$project_id)
                ->like('items.description', $searchTerm)
                ->groupBy('stock_cards.id')
                ->orderBy('projects.code', 'ASC')
                ->orderBy('items.name', 'ASC');
        }else if (empty($searchTerm)  && !empty($project_id)){
            // return $this->select('stock_cards.*, projects.code,items.name')
            //     ->join('projects','projects.id=stock_cards.project_id')
            //     ->join('items','items.id=stock_cards.item_id')
            //     ->orderBy('projects.code','ASC')
            //     ->orderBy('items.name','ASC') 
            //     ->like('projects.id', $project_id);       
            return $this->select('
                    stock_cards.*,
                    projects.code,
                    items.description,
                   
                ')
                ->join('projects', 'projects.id = stock_cards.project_id')
                ->join('items', 'items.id = stock_cards.item_id')
                ->join('stock_card_detail', 'stock_card_detail.stock_card_id = stock_cards.id')
                ->like('projects.id', $project_id)
                ->groupBy('stock_cards.id')
                
                ->orderBy('projects.code', 'ASC')
                ->orderBy('items.name', 'ASC');            
                
        }else{
            // return $this->select('stock_cards.*, projects.code,items.name')
            //     ->join('projects','projects.id=stock_cards.project_id')
            //     ->join('items','items.id=stock_cards.item_id')
            //     ->orderBy('projects.code','ASC')
            //     ->orderBy('items.name','ASC') 
            //     ->like('projects.id', $project_id);  

            return $this->select('
                    stock_cards.*,
                    projects.code,
                    items.name,
                    SUM(stock_card_detail.quantity) AS total_quantity
                ')
                ->join('projects', 'projects.id = stock_cards.project_id')
                ->join('items', 'items.id = stock_cards.item_id')
                ->join('stock_card_detail', 'stock_card_detail.stock_card_id = stock_cards.id')
                ->like('projects.id', $project_id)
                ->groupBy('stock_cards.id')
                ->having('total_quantity >', 0)
                ->orderBy('projects.code', 'ASC')
                ->orderBy('items.name', 'ASC');

        }

        return $this; // No search term, return all records
    }
    
}
