<?php

const _KHANH = true;

const _MODULES = 'auth';
const _ACTION = 'login';
//Khai bao db
const _HOST = 'localhost';
const _DB = 'quanlyphonghop';
const _USER = 'root';
const _PASSWORD = '';
const _DRIVER = 'mysql';

//debug error
const _DEBUG = true;

//thiet lap host
define('_HOST_URL', 'http://' . $_SERVER['HTTP_HOST'] . '/DuAnQuanLyPhongHop');
define('_HOST_URL_TEMPLATES', _HOST_URL . '/manager_course/templates');

//thiet lap patt
define('_PATH_URL' , __DIR__);
define('_PATH_URL_TEMPLATES', _PATH_URL . '/templates');