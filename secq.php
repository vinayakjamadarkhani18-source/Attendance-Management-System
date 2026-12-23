<?php
function sec_questions(){ return ["What is your mother's maiden name?","What was the name of your first school?","What is your favourite food?","What was your childhood nickname?","In which city were you born?","What is the name of your first pet?"]; }
function sec_norm($a){ return strtolower(trim(preg_replace('/\s+/', ' ', $a))); }
