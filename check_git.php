<?php
exec('git --version', $output, $return_var);
echo "Git Version Output:\n";
print_r($output);
echo "Return Var: $return_var\n";

exec('where git', $where_output, $where_return);
echo "\nWhere Git Output:\n";
print_r($where_output);
echo "Where Return: $where_return\n";
?>
