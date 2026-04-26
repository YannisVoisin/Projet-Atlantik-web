<?php
namespace App\Models;
use CodeIgniter\Model;
 
class ModeleContenir extends Model
{
    protected $table = 'contenir c';
    protected $primaryKey = 'LETTRECATEGORIE';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
 
    protected $allowedFields = ['nobateau', 'capacitemax'];
 
    public function getCapaciteMaximale()
    {
        return $this->join('bateau b', 'c.nobateau = b.nobateau', 'inner')
      ->join('traversee t', 'b.nobateau = t.nobateau',  'inner')
      ->select('capacitemax')
      ->get()->getResult();
    }
}