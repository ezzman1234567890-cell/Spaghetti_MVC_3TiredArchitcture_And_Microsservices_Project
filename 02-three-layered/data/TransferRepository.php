<?php
require_once __DIR__.'/../config/Database.php';
class TransferRepository { private PDO $db; public function __construct(){ $this->db=Database::connection(); } public function create($from,$to,$amount,$fromCur,$converted,$toCur){$this->db->prepare("INSERT INTO transfers(from_account,to_account,amount,from_currency,converted_amount,to_currency,created_at) VALUES(?,?,?,?,?,?,datetime('now'))")->execute([$from,$to,$amount,$fromCur,$converted,$toCur]);} public function latest(){return $this->db->query("SELECT * FROM transfers ORDER BY id DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);} }
