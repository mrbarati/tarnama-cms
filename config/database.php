<?php
return [
    'connections' => [
		  # default is required
	    'default' => [
		    'driver' => 'mysql',
		    'host' => 'localhost',
		    'port' => 3306,
		    'database' => 'db name',
		    'username' => 'db username',
		    'password' => 'db password',
		    'charset' => 'utf8mb4',
		    'collation' => 'utf8mb4_unicode_ci',
		    'backup'=>true,
	    ],
	    'mydb' => [
		    'driver' => 'postgres',
		    'host' => 'localhost',
		    'port' => 5432,
		    'database' => 'db name',
		    'username' => 'db username',
		    'password' => 'db password',
		    'charset' => 'utf8',
		    'backup'=>false,
		    'disable'=>false,
	    ],
      'mydb3' => [
        'target'=>'default'
      ],
    ],
];
