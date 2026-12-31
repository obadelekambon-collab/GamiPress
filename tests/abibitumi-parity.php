<?php
// Pure source-contract tests using the actual PHP function bodies, not WordPress or database acceptance.
// No network, user data, mail, payment, or production writes. Run: php tests/abibitumi-parity.php
error_reporting(E_ALL);
function load_core_function($file,$name) {
    $t=token_get_all(file_get_contents(__DIR__.'/../'.$file));
    $n=count($t);
    for($i=0;$i<$n;$i++) {
        if(!is_array($t[$i]) || $t[$i][0]!==T_FUNCTION) continue;
        $j=$i+1;
        while($j<$n && is_array($t[$j]) && $t[$j][0]===T_WHITESPACE) $j++;
        if(!is_array($t[$j]) || $t[$j][0]!==T_STRING || $t[$j][1]!==$name) continue;
        $s='';$depth=0;$started=false;
        for($k=$i;$k<$n;$k++) {
            $v=$t[$k];$s.=is_array($v)?$v[1]:$v;
            if($v==='{') {$started=true;$depth++;}
            if($v==='}' && --$depth===0 && $started) {eval($s);return;}
            if($v==='}' && !$started) throw new RuntimeException('unexpected brace');
        }
    }
    throw new RuntimeException('missing '.$name);
}
$filters=[];$log=[];$actions=[];$earned=[];$balance=100;$rank=3;$awardCount=0;$wp_filter=['gamipress_award_achievement'=>[]];
function apply_filters($hook,$v,...$args) {global $filters;return isset($filters[$hook])?$filters[$hook]($v,...$args):$v;}
function do_action($hook,...$args) {global $actions;$actions[]=[$hook,$args];}
function current_filter(){return '';}
function wp_parse_args($v,$d){return array_merge($d,$v);}
function wp_get_current_user(){return (object)['ID'=>7];}
function get_current_user_id(){return 7;}
function get_current_blog_id(){return 9;}
function absint($x){return abs((int)$x);}
function __($v,$domain=''){return $v;}
function gamipress_get_post_type($id){return 'badge';}
function gamipress_get_requirement_types_slugs(){return ['step'];}
function gamipress_insert_log($type,$uid,$access,$trigger,$meta){global $log;$log[]=[$type,$uid,$access,$trigger,$meta];}
function gamipress_is_achievement($id){return $id===42;}
function gamipress_is_requirement($id){return $id===43;}
function gamipress_build_achievement_object($id){return (object)['ID'=>$id,'post_type'=>'badge'];}
function gamipress_update_user_achievements($args){global $earned;$earned[]=$args;}
function gamipress_get_user_points($uid,$type){global $balance;return $balance;}
function gamipress_update_user_points($uid,$pts,$admin,$achievement,$type,$reason,$logtype){global $balance,$awardCount;$awardCount++;$balance+=$pts;return $balance;}
function gamipress_is_rank($rid){return in_array($rid,[2,3,4,'level'],true);}
function gamipress_get_user_rank_id($uid,$type){global $rank;return $rank;}
function gamipress_get_next_rank_id($id){return $id===4?4:$id+1;}
function gamipress_get_prev_user_rank_id($uid,$type){return 3;}
function gamipress_update_user_rank($uid,$rid,$admin,$aid){global $rank;$rank=$rid;return (object)['ID'=>$rid];}
function gamipress_revoke_achievement_to_user($rid,$uid){global $actions;$actions[]=['revoke_achievement',[$rid,$uid]];}
load_core_function('includes/functions/achievements.php','gamipress_log_user_achievement_award');
load_core_function('includes/rules-engine.php','gamipress_award_achievement_to_user');
foreach(['gamipress_award_points_to_user','gamipress_deduct_points_to_user'] as $n) load_core_function('includes/functions/points.php',$n);
foreach(['gamipress_get_next_user_rank_id','gamipress_award_rank_to_user','gamipress_revoke_rank_to_user','gamipress_upgrade_user_to_next_rank'] as $n)load_core_function('includes/functions/ranks.php',$n);
$count=0;
function check($cond,$label){global $count;if(!$cond)throw new RuntimeException('FAIL '.$label);echo 'PASS '.$label.PHP_EOL;$count++;}
check(gamipress_award_achievement_to_user(99,7)===false && count($earned)===0,'invalid achievement denies write');
gamipress_award_achievement_to_user(42);
check($earned[0]['user_id']===7&&$earned[0]['new_achievements'][0]->ID===42,'normal award and current-user default');
check($log[0][0]==='achievement_earn'&&$log[0][2]==='public'&&$log[0][4]['achievement_id']===42,'ordinary public achievement log');
$filters['gamipress_award_achievement_object']=function($v,$uid,$trigger,$site,$args){$v->annotation=$args['fixture'];return $v;};
$filters['gamipress_award_achievement_log_meta_data']=function($v,$uid,$aid,$trigger,$site,$args){return ['fixture'=>$args['fixture'],'achievement_id'=>999,'admin_id'=>999];};
gamipress_award_achievement_to_user(42,7,12,'test',9,['fixture'=>'synthetic']);
check($earned[1]['new_achievements'][0]->annotation==='synthetic','legacy award-object hook preserved');
check($log[1][4]['fixture']==='synthetic'&&$log[1][4]['achievement_id']===42,'legacy metadata hook preserves custom value and authoritative ID');
check($log[1][2]==='private'&&$log[1][4]['admin_id']===12,'admin log remains private and authoritative');
$filters['gamipress_award_achievement_object']=fn($v)=>false;$filters['gamipress_award_achievement_log_meta_data']=fn($v)=>'malformed';
gamipress_award_achievement_to_user(42,7);
check($earned[2]['new_achievements'][0]->ID===42&&!isset($log[2][4]['fixture']),'invalid hook results fall back safely');
gamipress_log_user_achievement_award(7,42,0,'legacy');
check($log[3][4]['achievement_id']===42,'original four-argument log contract');
check(gamipress_award_points_to_user(7,10,'points')===110,'positive points award');
check(gamipress_award_points_to_user(7,-5,'points')===115,'normal negative award sanitized positive');
$filters['gamipress_allow_award_points_to_user']=fn()=>false;
check(gamipress_award_points_to_user(7,30,'points')===115&&$awardCount===2,'points permission filter denies mutation');
check(gamipress_deduct_points_to_user(7,15,'points')===100,'points deduction sign normalized');
$filters['gamipress_allow_deduct_points_to_user']=fn()=>false;
check(gamipress_deduct_points_to_user(7,50,'points')===100&&$awardCount===3,'deduction permission filter denies mutation');
check(gamipress_award_rank_to_user(99,7)===false&&$rank===3,'invalid rank denies mutation');
check(gamipress_get_next_user_rank_id(7,'level')===4,'next rank uses current rank');
check(gamipress_upgrade_user_to_next_rank(7,'level')->ID===4,'next rank awarded');
check(gamipress_upgrade_user_to_next_rank(7,'level')===false,'top rank duplicate upgrade denied');
check(gamipress_revoke_rank_to_user(7,4)->ID===3,'rank revoke restores previous rank');
echo "PASS $count source-contract assertions; not WordPress/MariaDB integration acceptance".PHP_EOL;
