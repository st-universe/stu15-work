<?php

include_once ('BaseRepository.php');

class ColonyOrbitFieldRepository extends BaseRepository
{
    protected $table = 'stu_colonies_orbit';

    public function index($offset = 0, $limit = 10)
    {
        return $this->db->query("SELECT id, colonies_id, field_id, type FROM ".$this->table." LIMIT ? OFFSET ?", [$limit, $offset]);
    }
}
