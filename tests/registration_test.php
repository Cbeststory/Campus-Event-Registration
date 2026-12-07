<?php
// Simple automated database integration test. Run from a terminal after configuring the database:
// php tests/registration_test.php
require_once __DIR__ . '/../includes/bootstrap.php';
$tests=0;$passed=0;
function check_result(string $name,bool $ok):void{global $tests,$passed;$tests++;if($ok){$passed++;echo "[PASS] $name\n";}else{echo "[FAIL] $name\n";}}
$email='automated_test_'.bin2hex(random_bytes(4)).'@example.test';
try {
 $pdo->beginTransaction();
 $u=$pdo->prepare("INSERT INTO users(name,email,password,role) VALUES('Automated Test Student',?,?, 'student')");
 $u->execute([$email,password_hash('TestPassword123!',PASSWORD_DEFAULT)]);$uid=(int)$pdo->lastInsertId();
 $admin=$pdo->query("SELECT id FROM users WHERE role='admin' LIMIT 1")->fetchColumn();
 if(!$admin) throw new RuntimeException('Create an administrator before running this test.');
 $ev=$pdo->prepare("INSERT INTO events(title,description,venue,event_date,capacity,created_by) VALUES('Automated Test Event','Test event','Test Venue',DATE_ADD(NOW(), INTERVAL 2 DAY),1,?)");
 $ev->execute([$admin]);$eid=(int)$pdo->lastInsertId();
 $r=$pdo->prepare('INSERT INTO registrations(event_id,user_id) VALUES(?,?)');$r->execute([$eid,$uid]);
 $count=$pdo->prepare('SELECT COUNT(*) FROM registrations WHERE event_id=? AND user_id=?');$count->execute([$eid,$uid]);
 check_result('Student can register for an event',(int)$count->fetchColumn()===1);
 $duplicateBlocked=false;
 try{$r->execute([$eid,$uid]);}catch(PDOException $e){$duplicateBlocked=$e->getCode()==='23000';}
 check_result('Duplicate event registration is blocked',$duplicateBlocked);
 $capacity=(int)$pdo->query("SELECT capacity FROM events WHERE id=$eid")->fetchColumn();
 check_result('Event capacity is stored correctly',$capacity===1);
 $pdo->rollBack();
} catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();echo "[ERROR] ".$e->getMessage()."\n";}
echo "\n$passed of $tests tests passed.\n";
exit($passed===$tests && $tests>0 ? 0 : 1);
