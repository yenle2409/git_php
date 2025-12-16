<?php

//base chung status
const ACTIVE = 1;
const INACTIVE = 0;
const STATUS_PUBLIC = 2;
//base chung cho order

const ORDER_CREATE = 1;
const ORDER_PROCESSING = 2;
const ORDER_SHIPPED = 3;
const ORDER_SUCCESS = 4;
const ORDER_CANCEL = 5;

const STATUS_ACTIVE = 1;
const STATUS_INACTIVE = 0;
const TYPE_REGISTER = 'register';
const TYPE_FORGOT_PASS = 'forgot';
const SUCCESS_CODE = 200;
const NOT_FOUND_CODE = 404;
const AUTH_CODE = 401;
const FIBO_CODE = 403;
const SERVER_CODE = 500;
const VALIDATE_CODE = 422;
const BAD_REQUEST_CODE = 400;
const PAGE_SIZE_PRODUCT = 10;
const PAGE_SIZE_SHELF = 10;
const PAGE_SIZE_IMAGE_SHELF = 10;
const PAGE_SIZE_SELF_COMMENT = 10;
const PAGE_SIZE_LIST_NOTI = 10;

const MESSAGE_SUCCESS = 'success';
const MESSAGE_ERROR = 'error';

const ALERT_DANGER = 'alert-danger';
const ALERT_SUCCESS = 'alert-success';

const UPDATE_SUCCESS = "Cập nhật dũ liệu thành công.";
const UPDATE_FAIL = "Cập nhật dũ liệu thất bại.";
const CREATE_SUCCESS = "Thêm mới dũ liệu thành công.";
const CREATE_FAIL = "Thêm mới dũ liệu thất bại.";
const DELETE_SUCCESS = "Xóa dũ liệu thành công.";
const DELETE_FAIL = "Xóa dũ liệu thất bại.";

const POST_PER_PAGE = 10;
const POST_PER_PAGE_FE = 10;

const TYPE_CATEGORY_PAGE = 1;
const TYPE_CATEGORY_CATEGORY = 2;
const TYPE_CATEGORY_USER = 3;

const DISPLAY_FOREX = 1;
const DISPLAY_MONEY = 2;

const TYPE_SITE = 'site';
const TYPE_EMAIL = "email";
const TYPE_ADDRESS = "address";
const TYPE_PHONE = "phone";
const TYPE_FACEBOOK = 'facebook';
const TYPE_YOUTUBE = 'youtube';
const TYPE_TWITTER = 'twitter';
const TYPE_INSTAGRAM = 'instagram';
const TYPE_ABOUT = 'about';
const TYPE_GOOGLE = 'google+';
const TYPE_RRS = "rrs";
const TYPE_LINKEDLN = 'linkedln';

const PATH_HEADER = 'new/path/image_header';
const PATH_SIDE_BAR_1 = 'new/path/side_bar_1';
const PATH_SIDE_BAR_2 = 'new/path/side_bar_2';
const PATH_SIDE_BAR_3 = 'new/path/side_bar_3';
const PATH_SIDE_BAR_4 = 'new/path/side_bar_4';
const PATH_BODY = 'new/path/body';
const PATH_BODY2 = 'new/path/body2';
const PATH_DETAIL_CATEGORY = 'new/path/detail_category';
const PATH_LOGO = 'new/path/logo';
const PATH_DETAIL_POST = 'new/path/detail_post';
const PATH_SIDE_BAR_LEFT = 'new/path/sibebar_left';
const PATH_SIDE_BAR_RIGHT = 'new/path/sidebar_right';
const PATH_MODAL_1 = 'new/path/modal1';
const PATH_MODAL_2 = 'new/path/modal2';
const PATH_MODAL_3 = 'new/path/modal3';
const PATH_MODAL_4 = 'new/path/modal4';

const APPROVAL = 2;
const NOT_APPROVAL = 1;
const TYPE_CREATE_MASTER_DATA = 1;
const TYPE_CREATE_KEY = 2;
const CODE_KEY = 'general/api/key';

const CODE_CONFIG_ADS = 'config/ads/show';
const CODE_CONFIG_FORM_DATA = 'config/form-data/show';
const CODE_CONFIG_TITLE_FORM = 'config/form-data/title';
const CODE_CONFIG_MENU1_MOBILE_URL = 'config/menu1-mobile/url';
const CODE_CONFIG_MENU1_MOBILE_TITLE = 'config/menu1-mobile/title';
const CODE_CONFIG_MENU2_MOBILE_URL = 'config/menu2-mobile/url';
const CODE_CONFIG_MENU2_MOBILE_TITLE = 'config/menu2-mobile/title';