<?php
//XMXT cache file, DO NOT modify me!
//Created: Apr 12, 2026, 5:31
//Identify: 0a1d2d15350d31e35318301e849b9624

if(!defined('IN_XMXT'))
	exit();

$_MenusCache = array (
  0 => 
  array (
    'path' => '/home',
    'name' => 'homePage',
    'component' => '/dashboard/dataVisualize/index',
    'meta' => 
    array (
      'roles' => 'manageallowvisit',
      'icon' => 
      array (
        'type' => 'SVG',
        'name' => 'common-home',
      ),
      'title' => '后台首页',
      'isHide' => false,
      'isFull' => false,
      'isAffix' => false,
      'isKeepAlive' => true,
      'helpUrl' => 'https://mp.weixin.qq.com/s/9sr80kfAmnp2EmCuxme7Mg',
    ),
  ),
  1 => 
  array (
    'path' => '/user',
    'name' => 'userHome',
    'redirect' => '/user/profile',
    'meta' => 
    array (
      'roles' => 'manageallowvisit',
      'icon' => 
      array (
        'type' => 'SVG',
        'name' => 'common-personal',
      ),
      'title' => '个人中心',
      'isHide' => false,
      'isFull' => false,
      'isAffix' => false,
      'isKeepAlive' => true,
    ),
    'children' => 
    array (
      0 => 
      array (
        'path' => '/user/profile',
        'name' => 'userProfile',
        'component' => '/settings/profile/index',
        'meta' => 
        array (
          'roles' => 'manageallowvisit',
          'icon' => 
          array (
            'type' => 'SVG',
            'name' => 'menu-account',
          ),
          'title' => '账号信息',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
        ),
      ),
      1 => 
      array (
        'path' => '/user/mywork',
        'name' => 'userMyWork',
        'component' => '/user/mywork/index',
        'meta' => 
        array (
          'roles' => 'manageallowvisit',
          'icon' => 
          array (
            'type' => 'SVG',
            'name' => 'menu-achievement',
          ),
          'title' => '我的工作',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
        ),
      ),
      2 => 
      array (
        'path' => '/user/msgs',
        'name' => 'userMsgs',
        'component' => '/msgs/index',
        'meta' => 
        array (
          'roles' => 'manageallowvisit',
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'Message',
          ),
          'title' => '我的消息',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
          'useMsgStoreName' => 'unreadPmsNum',
        ),
        'children' => 
        array (
          0 => 
          array (
            'path' => '/user/msgs/write',
            'name' => 'userMsgsWrite',
            'component' => '/msgs/Write/index',
            'meta' => 
            array (
              'roles' => 'manageallowvisit',
              'icon' => 
              array (
                'type' => 'EL',
                'name' => 'Edit',
              ),
              'title' => '写消息',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
            ),
          ),
          1 => 
          array (
            'path' => '/user/msgs/inbox',
            'name' => 'userMsgsInbox',
            'component' => '/msgs/inbox/index',
            'meta' => 
            array (
              'roles' => 'manageallowvisit',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'common-inbox',
              ),
              'title' => '收件箱',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
              'useMsgStoreName' => 'unreadPmsNum',
            ),
          ),
          2 => 
          array (
            'path' => '/user/msgs/outbox',
            'name' => 'userMsgsOutdox',
            'component' => '/msgs/outbox/index',
            'meta' => 
            array (
              'roles' => 'manageallowvisit',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'common-outbox',
              ),
              'title' => '发件箱',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
            ),
          ),
        ),
      ),
      3 => 
      array (
        'path' => '/home/readann/:id',
        'name' => 'readAnn',
        'component' => '/home/readann/index',
        'meta' => 
        array (
          'roles' => 'manageallowvisit',
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'Reading',
          ),
          'title' => '阅读通知',
          'isHide' => true,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => false,
        ),
      ),
    ),
  ),
  2 => 
  array (
    'path' => '/items',
    'name' => 'items',
    'meta' => 
    array (
      'roles' => 'manageitems',
      'icon' => 
      array (
        'type' => 'SVG',
        'name' => 'common-project',
      ),
      'title' => '项目管理',
      'isHide' => false,
      'isFull' => false,
      'isAffix' => false,
      'isKeepAlive' => true,
      'useMsgStoreName' => 'itemMsgNumTotal',
    ),
    'children' => 
    array (
      0 => 
      array (
        'path' => '/items/post',
        'name' => 'itemPost',
        'component' => '/items/Post/index',
        'meta' => 
        array (
          'roles' => 
          array (
            0 => 'manageitempost',
          ),
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'Edit',
          ),
          'title' => '修改项目',
          'isHide' => true,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
        ),
      ),
      1 => 
      array (
        'path' => '/items/propose',
        'name' => 'itemPropose',
        'component' => '/items/Propose/index',
        'meta' => 
        array (
          'roles' => 
          array (
            0 => 'managepropose',
            1 => 'managepostpropose',
          ),
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'Promotion',
          ),
          'title' => '推介项目库',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
        ),
        'children' => 
        array (
          0 => 
          array (
            'path' => '/items/propose/index',
            'name' => 'itemProposeList',
            'component' => '/items/Propose/index',
            'meta' => 
            array (
              'roles' => 'managepropose',
              'icon' => 
              array (
                'type' => 'EL',
                'name' => 'List',
              ),
              'title' => '项目列表',
              'action' => '查看对外招商项目列表',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
            ),
          ),
          1 => 
          array (
            'path' => '/items/propose/post',
            'name' => 'postNewPropose',
            'component' => '/items/Propose/postPropose',
            'meta' => 
            array (
              'roles' => 'managepostpropose',
              'icon' => 
              array (
                'type' => 'EL',
                'name' => 'Plus',
              ),
              'title' => '发布项目',
              'action' => '发布对外招商项目',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
            ),
          ),
        ),
      ),
      2 => 
      array (
        'path' => '/items/undertracking',
        'name' => 'itemUndertracking',
        'component' => '/items/Undertracking/index',
        'meta' => 
        array (
          'roles' => 'manageitems',
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'ChatSquare',
          ),
          'title' => '在谈项目库',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
          'useMsgStoreName' => 'undertrackingMsgNum',
        ),
        'children' => 
        array (
          0 => 
          array (
            'path' => '/items/undertracking/new',
            'name' => 'itemUndertrackingNew',
            'component' => '/items/Post/index',
            'meta' => 
            array (
              'roles' => 'manageitempost',
              'icon' => 
              array (
                'type' => 'EL',
                'name' => 'Plus',
              ),
              'title' => '添加',
              'action' => '填报在谈项目信息',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
            ),
          ),
          1 => 
          array (
            'path' => '/items/undertracking/audited',
            'name' => 'itemUndertrackingAudited',
            'component' => '/items/Undertracking/index',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'common-audited',
              ),
              'title' => '已审核',
              'action' => '查看已审核在谈项目',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
              'showInTableCols' => 
              array (
                0 => 'discussDate',
              ),
            ),
          ),
          2 => 
          array (
            'path' => '/items/undertracking/pending',
            'name' => 'itemUndertrackingPending',
            'component' => '/items/Undertracking/index',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'common-pending',
              ),
              'title' => '待审核',
              'action' => '查看待审核在谈项目',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
              'showInTableCols' => 
              array (
                0 => 'discussDate',
              ),
              'useMsgStoreName' => 'undertrackingPendingNum',
            ),
          ),
          3 => 
          array (
            'path' => '/items/undertracking/apply',
            'name' => 'itemUndertrackingApply',
            'component' => '/items/Undertracking/index',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'menu-apply',
              ),
              'title' => '修改待审',
              'action' => '查看修改待审在谈项目',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
              'showInTableCols' => 
              array (
                0 => 'discussDate',
              ),
              'useMsgStoreName' => 'undertrackingApplyNum',
            ),
          ),
          4 => 
          array (
            'path' => '/items/undertracking/reject',
            'name' => 'itemUndertrackingReject',
            'component' => '/items/Undertracking/index',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'common-reject',
              ),
              'title' => '已驳回',
              'action' => '查看已驳回在谈项目',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
              'showInTableCols' => 
              array (
                0 => 'discussDate',
              ),
            ),
          ),
          5 => 
          array (
            'path' => '/items/undertracking/edit/:id/a/:a',
            'name' => 'itemUndertrackingEdit',
            'component' => '/items/Post/index',
            'meta' => 
            array (
              'roles' => 'manageitempost',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'common-itempost',
              ),
              'title' => '修改项目',
              'action' => '修改在谈项目',
              'isHide' => true,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => false,
            ),
          ),
        ),
      ),
      3 => 
      array (
        'path' => '/items/signed',
        'name' => 'itemSigned',
        'component' => '/items/Signed/index',
        'meta' => 
        array (
          'roles' => 'manageitems',
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'Files',
          ),
          'title' => '签约项目库',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
          'useMsgStoreName' => 'signMsgNum',
        ),
        'children' => 
        array (
          0 => 
          array (
            'path' => '/items/signed/new',
            'name' => 'itemSignedNew',
            'component' => '/items/Post/index',
            'meta' => 
            array (
              'roles' => 'manageitempost',
              'icon' => 
              array (
                'type' => 'EL',
                'name' => 'Plus',
              ),
              'title' => '添加项目',
              'action' => '填报签约项目',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
            ),
          ),
          1 => 
          array (
            'path' => '/items/signed/audited',
            'name' => 'itemSignedAudited',
            'component' => '/items/Signed/index',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'common-audited',
              ),
              'title' => '已审核',
              'action' => '查看已审核签约项目',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
              'showInTableCols' => 
              array (
                0 => 'signDate',
              ),
            ),
          ),
          2 => 
          array (
            'path' => '/items/signed/pending',
            'name' => 'itemSignedPending',
            'component' => '/items/Signed/index',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'common-pending',
              ),
              'title' => '待审核',
              'action' => '查看待审核签约项目',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
              'showInTableCols' => 
              array (
                0 => 'signDate',
              ),
              'useMsgStoreName' => 'signPendingNum',
            ),
          ),
          3 => 
          array (
            'path' => '/items/signed/apply',
            'name' => 'itemSignedApply',
            'component' => '/items/Signed/index',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'menu-apply',
              ),
              'title' => '修改待审',
              'action' => '查看签约项目待审核的修改申请',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
              'showInTableCols' => 
              array (
                0 => 'signDate',
              ),
              'useMsgStoreName' => 'signApplyNum',
            ),
          ),
          4 => 
          array (
            'path' => '/items/signed/reject',
            'name' => 'itemSignedReject',
            'component' => '/items/Signed/index',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'common-reject',
              ),
              'title' => '已驳回',
              'action' => '查看已驳回的签约项目',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
              'showInTableCols' => 
              array (
                0 => 'signDate',
              ),
            ),
          ),
          5 => 
          array (
            'path' => '/items/signed/edit/:id/a/:a',
            'name' => 'itemSignedEdit',
            'component' => '/items/Post/index',
            'meta' => 
            array (
              'roles' => 'manageitempost',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'common-itempost',
              ),
              'title' => '修改项目',
              'action' => '修改签约项目',
              'isHide' => true,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => false,
            ),
          ),
        ),
      ),
      4 => 
      array (
        'path' => '/items/groundbreak',
        'name' => 'itemGroundbreak',
        'component' => '/items/Groundbreak/index',
        'meta' => 
        array (
          'roles' => 'manageitems',
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'Van',
          ),
          'title' => '动工项目库',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
          'useMsgStoreName' => 'groundbreakNum',
        ),
        'children' => 
        array (
          0 => 
          array (
            'path' => '/items/groundbreak/new',
            'name' => 'itemGroundbreakNew',
            'component' => '/items/Post/index',
            'meta' => 
            array (
              'roles' => 'managesettings',
              'icon' => 
              array (
                'type' => 'EL',
                'name' => 'Plus',
              ),
              'title' => '添加',
              'action' => '填报动工项目',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
            ),
          ),
          1 => 
          array (
            'path' => '/items/groundbreak/audited',
            'name' => 'itemGroundbreakAudited',
            'component' => '/items/Groundbreak/index',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'common-audited',
              ),
              'title' => '已审核',
              'action' => '查看已审核动工项目',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
              'showInTableCols' => 
              array (
                0 => 'groundbreakDate',
              ),
            ),
          ),
          2 => 
          array (
            'path' => '/items/groundbreak/pending',
            'name' => 'itemGroundbreakPending',
            'component' => '/items/Groundbreak/index',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'common-pending',
              ),
              'title' => '待审核',
              'action' => '查看待审核动工项目',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
              'showInTableCols' => 
              array (
                0 => 'groundbreakDate',
              ),
              'useMsgStoreName' => 'groundbreakPendingNum',
            ),
          ),
          3 => 
          array (
            'path' => '/items/groundbreak/apply',
            'name' => 'itemGroundbreakApply',
            'component' => '/items/Groundbreak/index',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'menu-apply',
              ),
              'title' => '修改待审',
              'action' => '查看动工项目的待审核修改申请',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
              'showInTableCols' => 
              array (
                0 => 'groundbreakDate',
              ),
              'useMsgStoreName' => 'groundbreakApplyNum',
            ),
          ),
          4 => 
          array (
            'path' => '/items/groundbreak/reject',
            'name' => 'itemGroundbreakReject',
            'component' => '/items/Groundbreak/index',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'common-reject',
              ),
              'title' => '已驳回',
              'action' => '查看已驳回动工项目列表',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
              'showInTableCols' => 
              array (
                0 => 'groundbreakDate',
              ),
            ),
          ),
          5 => 
          array (
            'path' => '/items/groundbreak/edit/:id/a/:a',
            'name' => 'itemGroundbreakEdit',
            'component' => '/items/Post/index',
            'meta' => 
            array (
              'roles' => 'manageitempost',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'common-itempost',
              ),
              'title' => '修改项目',
              'action' => '修改动工项目情况',
              'isHide' => true,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => false,
            ),
          ),
        ),
      ),
      5 => 
      array (
        'path' => '/items/reportinvest',
        'name' => 'itemReportInvest',
        'component' => '/items/ReportInvest/index',
        'meta' => 
        array (
          'roles' => 'manageitems',
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'DataLine',
          ),
          'title' => '入库项目库',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
          'useMsgStoreName' => 'investReportNum',
        ),
        'children' => 
        array (
          0 => 
          array (
            'path' => '/items/reportinvest/new',
            'name' => 'itemReportInvestNew',
            'component' => '/items/ReportInvest/post',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'EL',
                'name' => 'Plus',
              ),
              'title' => '添加',
              'action' => '填报入库项目',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
            ),
          ),
          1 => 
          array (
            'path' => '/items/reportinvest/audited',
            'name' => 'itemReportInvestAudited',
            'component' => '/items/ReportInvest/index',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'common-audited',
              ),
              'title' => '已审核',
              'action' => '查看已审核入库项目列表',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
              'showInTableCols' => 
              array (
                0 => 'investReportDate',
              ),
            ),
          ),
          2 => 
          array (
            'path' => '/items/reportinvest/pending',
            'name' => 'itemReportInvestPending',
            'component' => '/items/ReportInvest/index',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'common-pending',
              ),
              'title' => '待审核',
              'action' => '查看待审核入库项目列表',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
              'showInTableCols' => 
              array (
                0 => 'investReportDate',
              ),
              'useMsgStoreName' => 'investReportPendingNum',
            ),
          ),
          3 => 
          array (
            'path' => '/items/reportinvest/apply',
            'name' => 'itemReportInvestApply',
            'component' => '/items/ReportInvest/index',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'menu-apply',
              ),
              'title' => '修改待审',
              'action' => '查看修改未审核已入库项目列表',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
              'showInTableCols' => 
              array (
                0 => 'investReportDate',
              ),
              'useMsgStoreName' => 'investReportApplyNum',
            ),
          ),
          4 => 
          array (
            'path' => '/items/reportinvest/reject',
            'name' => 'itemReportInvestReject',
            'component' => '/items/ReportInvest/index',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'common-reject',
              ),
              'title' => '已驳回',
              'action' => '查看已驳回入库项目列表',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
              'showInTableCols' => 
              array (
                0 => 'investReportDate',
              ),
            ),
          ),
          5 => 
          array (
            'path' => '/items/reportinvest/edit/:id/a/:a',
            'name' => 'itemReportInvestEdit',
            'component' => '/items/ReportInvest/post',
            'meta' => 
            array (
              'roles' => 'manageitempost',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'common-itempost',
              ),
              'title' => '修改项目',
              'action' => '修改入库项目情况',
              'isHide' => true,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => false,
            ),
          ),
        ),
      ),
      6 => 
      array (
        'path' => '/items/invest',
        'name' => 'itemInvest',
        'component' => '/items/Invest/index',
        'meta' => 
        array (
          'roles' => 'manageitems',
          'icon' => 
          array (
            'type' => 'SVG',
            'name' => 'common-rmb',
          ),
          'title' => '项目投资库',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
          'useMsgStoreName' => 'investNotUpdatedNum',
        ),
        'children' => 
        array (
          0 => 
          array (
            'path' => '/items/invest/list',
            'name' => 'itemInvestList',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'menu-wait',
              ),
              'title' => '正在报资',
              'action' => '查看正在报资项目列表',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
              'useMsgStoreName' => 'investNotUpdatedNum',
            ),
            'children' => 
            array (
              0 => 
              array (
                'path' => '/items/invest/list/all',
                'name' => 'itemInvestListAll',
                'component' => '/items/Invest/index',
                'meta' => 
                array (
                  'roles' => 'manageitems',
                  'icon' => 
                  array (
                    'type' => 'SVG',
                    'name' => 'common-register',
                  ),
                  'title' => '在库项目',
                  'action' => '查看所有在库项目',
                  'isHide' => false,
                  'isFull' => false,
                  'isAffix' => false,
                  'isKeepAlive' => true,
                ),
              ),
              1 => 
              array (
                'path' => '/items/invest/list/month',
                'name' => 'itemInvestListNoUpdateForCurrentMonth',
                'component' => '/items/Invest/index',
                'meta' => 
                array (
                  'roles' => 'manageitems',
                  'icon' => 
                  array (
                    'type' => 'SVG',
                    'name' => 'common-month',
                  ),
                  'title' => '当月未更新',
                  'action' => '查看正在当月未更新投资数据',
                  'isHide' => false,
                  'isFull' => false,
                  'isAffix' => false,
                  'isKeepAlive' => true,
                  'useMsgStoreName' => 'currentMonthInvestUnUpdatedNum',
                ),
              ),
              2 => 
              array (
                'path' => '/items/invest/list/year',
                'name' => 'NoUpdateForCurrentMonth',
                'component' => '/items/Invest/index',
                'meta' => 
                array (
                  'roles' => 'manageitems',
                  'icon' => 
                  array (
                    'type' => 'SVG',
                    'name' => 'common-year',
                  ),
                  'title' => '当年未更新',
                  'action' => '查看正在当年未更新投资数据',
                  'isHide' => false,
                  'isFull' => false,
                  'isAffix' => false,
                  'isKeepAlive' => true,
                  'useMsgStoreName' => 'investNeverUpdatedNum',
                ),
              ),
            ),
          ),
          1 => 
          array (
            'path' => '/items/invest/complete',
            'name' => 'itemInvestComplete',
            'component' => '/items/Invest/completeList',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'menu-complete',
              ),
              'title' => '报资结束',
              'action' => '查看报资结束项目列表',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
            ),
          ),
          2 => 
          array (
            'path' => '/items/invest/new',
            'name' => 'newInvestList',
            'component' => '/items/Invest/newInvestList',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'common-year',
              ),
              'title' => '当年投资库',
              'action' => '查看当年新增投资的项目清单',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
            ),
          ),
          3 => 
          array (
            'path' => '/items/invest/edit/:itemid',
            'name' => 'ivestEdit',
            'component' => '/items/Invest/Post/index',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'common-dollar',
              ),
              'title' => '到资管理',
              'isHide' => true,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
            ),
          ),
        ),
      ),
      7 => 
      array (
        'path' => '/items/operation',
        'name' => 'itemOperation',
        'component' => '/items/Operation/index',
        'meta' => 
        array (
          'roles' => 'manageitems',
          'icon' => 
          array (
            'type' => 'SVG',
            'name' => 'item-operation',
          ),
          'title' => '投产项目库',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
        ),
        'children' => 
        array (
          0 => 
          array (
            'path' => '/items/operation/new',
            'name' => 'itemOperationNew',
            'component' => '/items/Post/index',
            'meta' => 
            array (
              'roles' => 'managesettings',
              'icon' => 
              array (
                'type' => 'EL',
                'name' => 'Plus',
              ),
              'title' => '添加',
              'action' => '填报投产项目',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
            ),
          ),
          1 => 
          array (
            'path' => '/items/operation/audited',
            'name' => 'itemOperationAudited',
            'component' => '/items/Operation/index',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'common-audited',
              ),
              'title' => '已审核',
              'action' => '已审核投产项目列表',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
              'showInTableCols' => 
              array (
                0 => 'operationDate',
              ),
            ),
          ),
          2 => 
          array (
            'path' => '/items/operation/pending',
            'name' => 'itemOperationPending',
            'component' => '/items/Operation/index',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'common-pending',
              ),
              'title' => '待审核',
              'action' => '查看投产项目列表',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
              'showInTableCols' => 
              array (
                0 => 'operationDate',
              ),
            ),
          ),
          3 => 
          array (
            'path' => '/items/operation/apply',
            'name' => 'itemOperationApply',
            'component' => '/items/Operation/index',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'menu-apply',
              ),
              'title' => '修改待审',
              'action' => '查看已投产项目修身申请',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
              'showInTableCols' => 
              array (
                0 => 'operationDate',
              ),
            ),
          ),
          4 => 
          array (
            'path' => '/items/operation/reject',
            'name' => 'itemOperationReject',
            'component' => '/items/Operation/index',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'common-reject',
              ),
              'title' => '已驳回',
              'action' => '查看已驳回投产项目情况',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
              'showInTableCols' => 
              array (
                0 => 'operationDate',
              ),
            ),
          ),
          5 => 
          array (
            'path' => '/items/operation/edit/:id/a/:a',
            'name' => 'itemOperationEdit',
            'component' => '/items/Post/index',
            'meta' => 
            array (
              'roles' => 'manageitempost',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'common-itempost',
              ),
              'title' => '修改项目',
              'action' => '修改投产项目情况',
              'isHide' => true,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => false,
            ),
          ),
        ),
      ),
      8 => 
      array (
        'path' => '/items/abort',
        'name' => 'itemAbort',
        'component' => '/items/Abort/index',
        'meta' => 
        array (
          'roles' => 'manageitems',
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'Warning',
          ),
          'title' => '退出项目库',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
        ),
        'children' => 
        array (
          0 => 
          array (
            'path' => '/items/abort/index',
            'name' => 'abortList',
            'component' => '/items/Abort/index',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'EL',
                'name' => 'Close',
              ),
              'title' => '已退出项目',
              'action' => '查看已退出的项目',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
            ),
          ),
          1 => 
          array (
            'path' => '/items/abort/apply',
            'name' => 'abortApply',
            'component' => '/items/Abort/Apply/index',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'menu-apply',
              ),
              'title' => '申请记录',
              'action' => '查看申请退出的项目',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
            ),
          ),
          2 => 
          array (
            'path' => '/items/abort/apply/Submit',
            'name' => 'abortApplySubmit',
            'component' => '/items/Abort/Apply/Submit/index',
            'meta' => 
            array (
              'roles' => 'manageitems',
              'icon' => 
              array (
                'type' => 'SVG',
                'name' => 'menu-apply',
              ),
              'title' => '退出申请',
              'isHide' => true,
              'isFull' => false,
              'isAffix' => false,
              'isKeepAlive' => true,
            ),
          ),
        ),
      ),
      9 => 
      array (
        'path' => '/items/trash',
        'name' => 'itemTrash',
        'component' => '/items/Trash/index',
        'meta' => 
        array (
          'roles' => 'managecheckitems',
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'Delete',
          ),
          'title' => '项目回收站',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
        ),
      ),
    ),
  ),
  3 => 
  array (
    'path' => '/itemcenter',
    'name' => 'itemCenter',
    'component' => '/dashboard/itemCenter/index',
    'meta' => 
    array (
      'roles' => 'manageitems',
      'icon' => 
      array (
        'type' => 'SVG',
        'name' => 'menu-search',
      ),
      'title' => '项目查找',
      'isHide' => false,
      'isFull' => false,
      'isAffix' => false,
      'isKeepAlive' => false,
    ),
    'children' => 
    array (
      0 => 
      array (
        'path' => '/items/read/:id',
        'name' => 'itemReader',
        'component' => '/items/Read/index',
        'meta' => 
        array (
          'roles' => 'manageitems',
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'View',
          ),
          'title' => '项目浏览',
          'action' => '项目中心浏览项目情况',
          'isHide' => true,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => false,
        ),
      ),
    ),
  ),
  4 => 
  array (
    'path' => '/dataanalysis',
    'name' => 'itemSum',
    'meta' => 
    array (
      'roles' => 'manageitems',
      'icon' => 
      array (
        'type' => 'SVG',
        'name' => 'menu-sum',
      ),
      'title' => '数据分析',
      'isHide' => false,
      'isFull' => false,
      'isAffix' => false,
      'isKeepAlive' => false,
    ),
    'children' => 
    array (
      0 => 
      array (
        'path' => '/dataanalysis/undertracking',
        'name' => 'itemSumUndertracking',
        'component' => '/dashboard/itemSum/undertracking/index',
        'meta' => 
        array (
          'roles' => 'manageitems',
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'ChatSquare',
          ),
          'title' => '项目信息',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => false,
        ),
      ),
      1 => 
      array (
        'path' => '/dataanalysis/sign',
        'name' => 'itemSumSign',
        'component' => '/dashboard/itemSum/sign/index',
        'meta' => 
        array (
          'roles' => 'manageitems',
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'Files',
          ),
          'title' => '签约情况',
          'action' => '查看签约项目情况分析',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => false,
        ),
      ),
      2 => 
      array (
        'path' => '/dataanalysis/groundbreak',
        'name' => 'itemSumGroundbreak',
        'component' => '/dashboard/itemSum/groundbreak/index',
        'meta' => 
        array (
          'roles' => 'manageitems',
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'Van',
          ),
          'title' => '开工情况',
          'action' => '查看开工项目情况分析',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => false,
        ),
      ),
      3 => 
      array (
        'path' => '/dataanalysis/investreport',
        'name' => 'itemSumInvestReport',
        'component' => '/dashboard/itemSum/investreport/index',
        'meta' => 
        array (
          'roles' => 'manageitems',
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'DataLine',
          ),
          'title' => '入库情况',
          'action' => '查看入库项目情况分析',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => false,
        ),
      ),
      4 => 
      array (
        'path' => '/dataanalysis/invest',
        'name' => 'itemSumInvest',
        'component' => '/dashboard/itemSum/invest/index',
        'meta' => 
        array (
          'roles' => 'manageitems',
          'icon' => 
          array (
            'type' => 'SVG',
            'name' => 'common-investlist',
          ),
          'title' => '到资情况',
          'action' => '查看到资情况分析',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => false,
        ),
      ),
    ),
  ),
  5 => 
  array (
    'path' => 'settings',
    'name' => 'settings',
    'redirect' => '',
    'meta' => 
    array (
      'roles' => 'managesettings',
      'icon' => 
      array (
        'type' => 'SVG',
        'name' => 'common-setting',
      ),
      'title' => '系统管理',
      'isHide' => false,
      'isFull' => false,
      'isAffix' => false,
      'isKeepAlive' => true,
    ),
    'children' => 
    array (
      0 => 
      array (
        'path' => '/settings/params',
        'name' => 'settingsParams',
        'component' => '/settings/params/index',
        'meta' => 
        array (
          'roles' => 'managesettings',
          'icon' => 
          array (
            'type' => 'SVG',
            'name' => 'menu-params',
          ),
          'title' => '系统参数',
          'action' => '管理系统参数',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
        ),
      ),
      1 => 
      array (
        'path' => '/settings/users',
        'name' => 'settingsUsers',
        'component' => '/settings/users/systemusers/index',
        'meta' => 
        array (
          'roles' => 'manageallocmember',
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'UserFilled',
          ),
          'title' => '用户管理',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
        ),
      ),
      2 => 
      array (
        'path' => '/settings/usergroups',
        'name' => 'settingsUsergroups',
        'component' => '/settings/Usergroups/index',
        'meta' => 
        array (
          'roles' => 'manageusergroups',
          'icon' => 
          array (
            'type' => 'SVG',
            'name' => 'menu-auth',
          ),
          'title' => '权限分配',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
        ),
      ),
      3 => 
      array (
        'path' => '/settings/encoded',
        'name' => 'settingsEncoded',
        'component' => '/system/encodedTables/index',
        'meta' => 
        array (
          'roles' => 'managesettings',
          'icon' => 
          array (
            'type' => 'SVG',
            'name' => 'menu-auth',
          ),
          'title' => '加密表格',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
        ),
      ),
      4 => 
      array (
        'path' => '/settings/itemfields',
        'name' => 'settingsItemFields',
        'component' => '/system/ItemFields/index',
        'meta' => 
        array (
          'roles' => 'managesettings',
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'Mouse',
          ),
          'title' => '项目字段',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
        ),
      ),
      5 => 
      array (
        'path' => '/settings/logs',
        'name' => 'settingsLogs',
        'component' => '/system/systemLog/index',
        'meta' => 
        array (
          'roles' => 'managesettings',
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'Reading',
          ),
          'title' => '系统日志',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => false,
        ),
      ),
      6 => 
      array (
        'path' => '/settings/test',
        'name' => 'settingsTest',
        'component' => '/test/index',
        'meta' => 
        array (
          'roles' => 'managesettings',
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'Reading',
          ),
          'title' => '组件测试',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => false,
        ),
      ),
      7 => 
      array (
        'path' => '/settings/online-users',
        'name' => 'settingsOnline',
        'component' => '/system/Online/index',
        'meta' => 
        array (
          'roles' => 'managesettings',
          'icon' => 
          array (
            'type' => 'SVG',
            'name' => 'common-online',
          ),
          'title' => '在线用户',
          'action' => '查看在线用户',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => false,
        ),
      ),
    ),
  ),
  6 => 
  array (
    'path' => '/wx',
    'name' => 'wxApp',
    'meta' => 
    array (
      'roles' => 
      array (
        0 => 'manageReadArticle',
        1 => 'managePostArticle',
        2 => 'manageArticleNeedCheck',
        3 => 'manageArticleChannels',
        4 => 'manageCheckArticle',
      ),
      'icon' => 
      array (
        'type' => 'SVG',
        'name' => 'common-weixin',
      ),
      'title' => '小程序管理',
      'isHide' => false,
      'isFull' => false,
      'isAffix' => false,
    ),
    'children' => 
    array (
      0 => 
      array (
        'path' => '/wx/articlechannles',
        'name' => 'contentArticleChannles',
        'meta' => 
        array (
          'roles' => 
          array (
            0 => 'manageArticleChannels',
          ),
          'icon' => 
          array (
            'type' => 'SVG',
            'name' => 'menu-articlechannles',
          ),
          'title' => '栏目管理',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
        ),
        'children' => 
        array (
          0 => 
          array (
            'path' => '/wx/articlechannels/list',
            'name' => 'articleChannelList',
            'component' => '/wxApp/ArticleChannels/index',
            'meta' => 
            array (
              'roles' => 
              array (
                0 => 'manageArticleChannels',
              ),
              'icon' => 
              array (
                'type' => 'EL',
                'name' => 'List',
              ),
              'title' => '栏目列表',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
            ),
          ),
        ),
      ),
      1 => 
      array (
        'path' => '/wx/article',
        'name' => 'wxArticle',
        'meta' => 
        array (
          'roles' => 
          array (
            0 => 'manageCheckArticle',
            1 => 'managePostArticle',
          ),
          'icon' => 
          array (
            'type' => 'SVG',
            'name' => 'menu-article',
          ),
          'title' => '文章管理',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
        ),
        'children' => 
        array (
          0 => 
          array (
            'path' => '/wx/article/list',
            'name' => 'wxArticleList',
            'component' => '/wxApp/Articles/list',
            'meta' => 
            array (
              'roles' => 
              array (
                0 => 'manageReadArticle',
              ),
              'icon' => 
              array (
                'type' => 'EL',
                'name' => 'List',
              ),
              'title' => '文章列表',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
            ),
          ),
          1 => 
          array (
            'path' => '/wx/article/post',
            'name' => 'contentArticlePost',
            'component' => '/wxApp/Articles/post',
            'meta' => 
            array (
              'roles' => 
              array (
                0 => 'managePostArticle',
              ),
              'icon' => 
              array (
                'type' => 'EL',
                'name' => 'Edit',
              ),
              'title' => '发表文章',
              'isHide' => false,
              'isFull' => false,
              'isAffix' => false,
            ),
          ),
        ),
      ),
      2 => 
      array (
        'path' => '/wx/locations',
        'name' => 'wxLocations',
        'component' => '/wxApp/Locations/index',
        'meta' => 
        array (
          'roles' => 
          array (
            0 => 'managelocation',
          ),
          'icon' => 
          array (
            'type' => 'SVG',
            'name' => 'common-location',
          ),
          'title' => '承载平台',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
        ),
      ),
      3 => 
      array (
        'path' => '/wx/locations/post',
        'name' => 'wxLocationsPost',
        'component' => '/wxApp/Locations/post',
        'meta' => 
        array (
          'roles' => 
          array (
            0 => 'managelocation',
          ),
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'List',
          ),
          'title' => '承载平台数据编辑',
          'isHide' => true,
          'isFull' => false,
          'isAffix' => false,
        ),
      ),
      4 => 
      array (
        'path' => '/wx/industries',
        'name' => 'wxIndustries',
        'component' => '/wxApp/Industries/index',
        'meta' => 
        array (
          'roles' => 
          array (
            0 => 'manageitemindustry',
          ),
          'icon' => 
          array (
            'type' => 'SVG',
            'name' => 'common-industry',
          ),
          'title' => '重点产业',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
        ),
      ),
      5 => 
      array (
        'path' => '/wx/industries/post',
        'name' => 'wxIndustriesPost',
        'component' => '/wxApp/Industries/post',
        'meta' => 
        array (
          'roles' => 
          array (
            0 => 'manageitemindustry',
          ),
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'Edit',
          ),
          'title' => '修改微信小程序显示的重点产业',
          'action' => '修改微信小程序显示的重点产业',
          'isHide' => true,
          'isFull' => false,
          'isAffix' => false,
        ),
      ),
      6 => 
      array (
        'path' => '/wx/propose',
        'name' => 'wxPropose',
        'component' => '/wxApp/Propose/index',
        'meta' => 
        array (
          'roles' => 
          array (
            0 => 'manageWxClient',
          ),
          'icon' => 
          array (
            'type' => 'SVG',
            'name' => 'common-corp',
          ),
          'title' => '招商项目',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
        ),
      ),
    ),
  ),
  7 => 
  array (
    'path' => '/statsettings',
    'name' => 'statSettings',
    'redirect' => '',
    'meta' => 
    array (
      'roles' => 
      array (
        0 => 'manageitemindustry',
        1 => 'manageitemunit',
        2 => 'managelocation',
      ),
      'icon' => 
      array (
        'type' => 'SVG',
        'name' => 'common-reportset',
      ),
      'title' => '统计管理',
      'isHide' => false,
      'isFull' => false,
      'isAffix' => false,
      'isKeepAlive' => true,
    ),
    'children' => 
    array (
      0 => 
      array (
        'path' => '/statsettings/industry',
        'name' => 'statsIndustry',
        'component' => '/settings/industries/index',
        'meta' => 
        array (
          'roles' => 'manageitemindustry',
          'icon' => 
          array (
            'type' => 'SVG',
            'name' => 'menu-hitech',
          ),
          'title' => '产业管理',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
        ),
      ),
      1 => 
      array (
        'path' => '/settings/users/itemusers',
        'name' => 'settingsUsersItemUsers',
        'component' => '/settings/users/itemunits/index',
        'meta' => 
        array (
          'roles' => 'manageitemunit',
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'Avatar',
          ),
          'title' => '项目单位',
          'action' => '项目单位管理',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
        ),
      ),
      2 => 
      array (
        'path' => '/statsettings/locations',
        'name' => 'statsParks',
        'component' => '/settings/locations/index',
        'meta' => 
        array (
          'roles' => 'managelocation',
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'Position',
          ),
          'title' => '承载板块',
          'action' => '承载板块管理',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
        ),
      ),
      3 => 
      array (
        'path' => '/statsettings/tasks',
        'name' => 'statsTask',
        'component' => '/settings/tasks/index',
        'meta' => 
        array (
          'roles' => 'managetask',
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'Odometer',
          ),
          'title' => '任务设置',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
        ),
      ),
      4 => 
      array (
        'path' => '/statsettings/reset',
        'name' => 'statsReset',
        'component' => '/settings/StatsReset/index',
        'meta' => 
        array (
          'roles' => 'managesettings',
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'SetUp',
          ),
          'title' => '数据校验',
          'action' => '统计数据校验',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
        ),
      ),
    ),
  ),
  8 => 
  array (
    'path' => '/events',
    'name' => 'events',
    'component' => '/Events/Meetings/index',
    'meta' => 
    array (
      'roles' => 
      array (
        0 => 'managecreatemeeting',
        1 => 'manageattendmeeting',
        2 => 'managepostinvestigate',
        3 => 'managecheckinvestigate',
      ),
      'icon' => 
      array (
        'type' => 'SVG',
        'name' => 'common-events',
      ),
      'title' => '活动管理',
      'isHide' => false,
      'isFull' => false,
      'isAffix' => false,
      'isKeepAlive' => true,
    ),
    'children' => 
    array (
      0 => 
      array (
        'path' => '/events/meetings',
        'name' => 'eventsMeetings',
        'component' => '/Events/Meetings/index',
        'meta' => 
        array (
          'roles' => 
          array (
            0 => 'managecreatemeeting',
            1 => 'manageattendmeeting',
          ),
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'Mic',
          ),
          'title' => '推介活动',
          'action' => '查看推介活动列表',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
        ),
      ),
      1 => 
      array (
        'path' => '/events/meetings/:id',
        'name' => 'eventsMeetingsAttend',
        'component' => '/Events/Meetings/Attend',
        'meta' => 
        array (
          'roles' => 
          array (
            0 => 'managecreatemeeting',
            1 => 'manageattendmeeting',
          ),
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'CirclePlusFilled',
          ),
          'title' => '参加活动',
          'isHide' => true,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => true,
        ),
      ),
    ),
  ),
  9 => 
  array (
    'path' => '/archives',
    'name' => 'archives',
    'meta' => 
    array (
      'roles' => 
      array (
        0 => 'manageallowvisit',
      ),
      'icon' => 
      array (
        'type' => 'SVG',
        'name' => 'menu-doccenter',
      ),
      'title' => '项目档案',
      'isHide' => false,
      'isFull' => false,
      'isAffix' => false,
      'isKeepAlive' => false,
    ),
    'children' => 
    array (
      0 => 
      array (
        'path' => '/archives/items',
        'name' => 'archivesItemIndex',
        'component' => '/archives/itemIndex',
        'meta' => 
        array (
          'roles' => 
          array (
            0 => 'manageallowvisit',
          ),
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'Search',
          ),
          'title' => '项目索引',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => false,
        ),
      ),
      1 => 
      array (
        'path' => '/archives/archiveindex',
        'name' => 'itemArchivesType',
        'component' => '/archives/itemArchives',
        'meta' => 
        array (
          'roles' => 
          array (
            0 => 'manageallowvisit',
          ),
          'icon' => 
          array (
            'type' => 'EL',
            'name' => 'Search',
          ),
          'title' => '档案索引',
          'isHide' => false,
          'isFull' => false,
          'isAffix' => false,
          'isKeepAlive' => false,
        ),
      ),
    ),
  ),
  10 => 
  array (
    'path' => '/refreshcache',
    'name' => 'refreshCache',
    'component' => '/refreshcache/index',
    'meta' => 
    array (
      'roles' => 'manageallowvisit',
      'icon' => 
      array (
        'type' => 'SVG',
        'name' => 'menu-cache',
      ),
      'title' => '更新缓存',
      'isHide' => false,
      'isFull' => false,
      'isAffix' => false,
      'isKeepAlive' => true,
    ),
  ),
);?>