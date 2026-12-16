<?php

namespace App\Models;

use CodeIgniter\Model;

class PackageModel extends Model
{
    protected $table         = 'packages';
    protected $primaryKey    = 'package_id';
    protected $returnType    = 'array';
    protected $allowedFields = ['name', 'price', 'facility_id', 'corporate_only', 'privileges'];

    /**
     * All packages with the name and units of the facility each one uses.
     */
    public function getWithFacility(): array
    {
        return $this->select('packages.*, facilities.name AS facility_name, facilities.units')
            ->join('facilities', 'facilities.facility_id = packages.facility_id')
            ->orderBy('packages.package_id')
            ->findAll();
    }
}
