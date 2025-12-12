<?php
return [
  // Database configuration
  'database' => [

    'vm' => [
      'host'     => 'localhost',
      'port'     => 3306,
      'dbname'   => 'TeamProject',
      'charset'  => 'utf8mb4'
    ],

    'remote' => [
      'host'     => '34.142.95.76',  // change this every time starting the vm 
      'port'     => 3306,
      'dbname'   => 'TeamProject',
      'username' => 'webremote',    // to access sql remotely (dont have to upload ur work to the vm contantly to check)
      'password' => 'Password123',
      'charset'  => 'utf8mb4',
    ],
  ],


  'users' => [
      'manager' => [
        'email'=> 'manager@manager.com',
        'password' => 'manager123',
        'permission' => 'manager'
      ],
      'employee' => [
        'email' => 'employee@employee.com',
        'password' => 'employee123',
        'permission' => 'employee'
      ],
      'teamleader' => [
        'email' => 'teamleader@teamleader.com',
        'password' => 'teamleader123',
        'permission' => 'teamleader'
      ]

  ],
];
?>