<?php

namespace App\Models;

use CodeIgniter\Model;

class FacilityModel extends Model
{
    protected $table         = 'facilities';
    protected $primaryKey    = 'facility_id';
    protected $returnType    = 'array';
    protected $allowedFields = ['name', 'units', 'description', 'image'];
}
