<?php

include_once ('BaseRepository.php');

class ColonyUndergroundFieldRepository extends BaseRepository
{
    protected $table = 'stu_colonies_underground';

    public function index($offset = 0, $limit = 10)
    {
        return $this->db->query("SELECT id, colonies_id, field_id, type FROM ".$this->table." LIMIT ? OFFSET ?", [$limit, $offset]);
    }
}
