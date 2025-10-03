<?php

function mading_get_color_schemes() {
	
	return apply_filters(
		'mading_color_schemes',
		array(
			'default' => array(
				'label'  => __( 'Donker', 'mading' ),
				'colors' => array(
					'#ffffff', // mading body background 0
					'#ffffff', // mading wrapper background 1
					'#333333', // mading text global color 2
					'#003355', // mading link global color 3
					'#003355', // mading kontak head bg 4
					'#ffffff', // mading kontak head color 5 
					'#ffcc33', // mading kontak head ikon bg 6
					'#003355', // mading kontak head ikon color 7
					'#ffffff', // mading head menu bg color 8
					'#003355', // mading head menu link color 9
					'#003355', // mading head sub menu bg color 10
					'#ffffff', // mading head sub menu link color 11
					'#ffcc00', // mading head sub menu hover bg color 12
					'#003355', // mading head sub menu hover link color 13
					'#003355', // mading head search box bg 14
					'#ffcc00', // mading head search box input  bg 15
					'#003355', // mading head search box input color 16
					'#ffffff', // mading head search box button bg 17
					'#003355', // mading head search box button color 18
					'#ffffff', // mading info sekolah background 19
					'#003355', // mading info sekolah text color 20
					'#3B5991', // mading info sekolah fb bg 21
					'#ffffff', // mading info sekolah fb color 22
					'#33bbff', // mading info sekolah tw bg 23
					'#ffffff', // mading info sekolah tw color 24
					'#ec2164', // mading info sekolah ig bg 25
					'#ffffff', // mading info sekolah ig color 26
					'#dd3333', // mading info sekolah yt bg 27
					'#ffffff', // mading info sekolah yt color 28
					'#ffcc33', // mading info sekolah em bg 29
					'#ffffff', // mading info sekolah em color 30
					'#14c85a', // mading info sekolah wa bg 31
					'#ffffff', // mading info sekolah wa color 32
					'#003355', // mading running text bg color 33
					'#ffffff', // mading running text text color 34
					'#ffcc00', // mading running text link color 35
					'#ffcc00', // mading running text date bg color 36
					'#003355', // mading running text date text color 37
					'#ffffff', // mading news and editorial bg 38
					'#ffcc00', // mading news span bg color 39
					'#003355', // mading news span text color 40
					'#000000', // mading news overlay bg color 41
					'#ffcc00', // mading news overlay text color 42
					'#ffffff', // mading news overlay link color 43
					'#003355', // mading editorial box bg 44
					'#ffffff', // mading editorial box link color 45
					'#ffcc00', // mading editorial box aksen color 46
					'#ffffff', // mading four box bg color 47
					'#003355', // mading four peng head color 48
					'#ffcc00', // mading four peng head aksen color 49
					'#000000', // mading four peng box overlay bg color 50
					'#ffcc00', // mading four peng box overlay text color 51
					'#ffffff', // mading four peng box overlay link color 52
					'#f7f7f7', // mading four peng box bg color 53
					'#ff0000', // mading four peng box text color 54
					'#003355', // mading four peng box link color 55
					'#ffcc00', // mading four peng box button bg 56
					'#003355', // mading four peng box button color 57
					'#003355', // mading four blog head color 58
					'#ffcc00', // mading four blog head aksen color 59
					'#000000', // mading four blog box overlay bg color 60
					'#ffcc00', // mading four blog box overlay text color 61
					'#ffffff', // mading four blog box overlay link color 62
					'#f7f7f7', // mading four blog box bg color 63
					'#ff0000', // mading four blog box text color 64
					'#003355', // mading four blog box link color 65
					'#ffcc00', // mading four blog box button bg 66
					'#003355', // mading four blog box button color 67
					'#003355', // mading four fasilitas head color 68
					'#ffcc00', // mading four fasilitas head aksen color 69
					'#000000', // mading four fasilitas head overlay bg color 70
					'#ffcc00', // mading four fasilitas head overlay text color 71
					'#ffffff', // mading four fasilitas head overlay link color 72
					'#f7f7f7', // mading four fasilitas box bg color 73
					'#ff0000', // mading four fasilitas box text color 74
					'#003355', // mading four fasilitas box link color 75
					'#ffcc00', // mading four fasilitas box button bg 76
					'#003355', // mading four fasilitas box button color 77
					'#003355', // mading four ekstra head color 78
					'#ffcc00', // mading four ekstra head aksen color 79
					'#000000', // mading four ekstra box overlay bg colorr 80
					'#ffcc00', // mading four ekstra box overlay text color 81
					'#ffffff', // mading four ekstra box overlay link color 82
					'#f7f7f7', // mading four ekstra box bg color 83
					'#ff0000', // mading four ekstra box text color 84
					'#003355', // mading four ekstra box link color 85
					'#ffcc00', // mading four ekstra box button bg 86
					'#003355', // mading four ekstra box button color 87
					'#003355', // mading home agenda bg color 88
					'#ffffff', // mading home agenda head color 89
					'#ffcc00', // mading home agenda date color 90
					'#ffffff', // mading home agenda title color 91
					'#ffffff', // mading galeri home bg color 92
					'#003355', // mading galeri home box bg color 93
					'#ffffff', // mading galeri home box text color 94
					'#003355', // mading quotes home bg color 95
					'#ffcc00', // mading quotes home text color 96
					'#eeeeee', // mading quotes home head color 97
					'#ffffff', // mading home slider guru bg color 98
					'#003355', // mading home slider guru head color 99
					'#ffcc00', // mading home slider guru aksen color 100
					'#ffffff', // mading home video bg color 101
					'#003355', // mading home video head color 102
					'#ffcc00', // mading home video aksen color 103
					'#003355', // mading single pos heading color 104
					'#000000', // mading related pos bg color 105
					'#ffcc00', // mading related pos text color 106
					'#ffffff', // mading related pos link color 107
					'#003355', // mading pagination bg color 108
					'#ffcc00', // mading pagination text color 109
					'#ffcc00', // mading pagination altif bg color 110
		            '#003355', // mading pagination aktif text color 111
		            '#003355', // mading footer bg color 112
		            '#eeeeee', // mading footer text color 113
		            '#ffffff', // mading footer link color 114
		            '#ffcc00', // mading footer to top bg color 115
		            '#003355', // mading footer to top text color 116
				),
			),
			'tosca' => array(
				'label'  => __( 'Tosca', 'mading' ),
				'colors' => array(
					'#ffffff', // mading body background 0
					'#ffffff', // mading wrapper background 1
					'#222222', // mading text global color 2
					'#65bd77', // mading link global color 3
					'#65bd77', // mading kontak head bg 4
					'#ffffff', // mading kontak head color 5 
					'#118811', // mading kontak head ikon bg 6
					'#ffffff', // mading kontak head ikon color 7
					'#ffffff', // mading head menu bg color 8
					'#65bd77', // mading head menu link color 9
					'#65bd77', // mading head sub menu bg color 10
					'#ffffff', // mading head sub menu link color 11
					'#ffffff', // mading head sub menu hover bg color 12
					'#65bd77', // mading head sub menu hover link color 13
					'#65bd77', // mading head search box bg 14
					'#ffffff', // mading head search box input  bg 15
					'#65bd77', // mading head search box input color 16
					'#222222', // mading head search box button bg 17
					'#ffffff', // mading head search box button color 18
					'#ffffff', // mading info sekolah background 19
					'#222222', // mading info sekolah text color 20
					'#3B5991', // mading info sekolah fb bg 21
					'#ffffff', // mading info sekolah fb color 22
					'#33bbff', // mading info sekolah tw bg 23
					'#ffffff', // mading info sekolah tw color 24
					'#ec2164', // mading info sekolah ig bg 25
					'#ffffff', // mading info sekolah ig color 26
					'#dd3333', // mading info sekolah yt bg 27
					'#ffffff', // mading info sekolah yt color 28
					'#ff9900', // mading info sekolah em bg 29
					'#ffffff', // mading info sekolah em color 30
					'#14c85a', // mading info sekolah wa bg 31
					'#ffffff', // mading info sekolah wa color 32
					'#65bd77', // mading running text bg color 33
					'#ffffff', // mading running text text color 34
					'#222222', // mading running text link color 35
					'#118811', // mading running text date bg color 36
					'#ffffff', // mading running text date text color 37
					'#ffffff', // mading news and editorial bg 38
					'#65bd77', // mading news span bg color 39
					'#ffffff', // mading news span text color 40
					'#000000', // mading news overlay bg color 41
					'#ffffff', // mading news overlay text color 42
					'#ffffff', // mading news overlay link color 43
					'#65bd77', // mading editorial box bg 44
					'#ffffff', // mading editorial box link color 45
					'#ffffff', // mading editorial box aksen color 46
					'#ffffff', // mading four box bg color 47
					'#65bd77', // mading four peng head color 48
					'#222222', // mading four peng head aksen color 49
					'#000000', // mading four peng box overlay bg color 50
					'#ffffff', // mading four peng box overlay text color 51
					'#ffffff', // mading four peng box overlay link color 52
					'#f7f7f7', // mading four peng box bg color 53
					'#888888', // mading four peng box text color 54
					'#555555', // mading four peng box link color 55
					'#65bd77', // mading four peng box button bg 56
					'#ffffff', // mading four peng box button color 57
					'#65bd77', // mading four blog head color 58
					'#222222', // mading four blog head aksen color 59
					'#000000', // mading four blog box overlay bg color 60
					'#ffffff', // mading four blog box overlay text color 61
					'#ffffff', // mading four blog box overlay link color 62
					'#f7f7f7', // mading four blog box bg color 63
					'#888888', // mading four blog box text color 64
					'#555555', // mading four blog box link color 65
					'#65bd77', // mading four blog box button bg 66
					'#ffffff', // mading four blog box button color 67
					'#65bd77', // mading four fasilitas head color 68
					'#222222', // mading four fasilitas head aksen color 69
					'#000000', // mading four fasilitas head overlay bg color 70
					'#ffffff', // mading four fasilitas head overlay text color 71
					'#ffffff', // mading four fasilitas head overlay link color 72
					'#f7f7f7', // mading four fasilitas box bg color 73
					'#888888', // mading four fasilitas box text color 74
					'#555555', // mading four fasilitas box link color 75
					'#65bd77', // mading four fasilitas box button bg 76
					'#ffffff', // mading four fasilitas box button color 77
					'#65bd77', // mading four ekstra head color 78
					'#222222', // mading four ekstra head aksen color 79
					'#000000', // mading four ekstra box overlay bg colorr 80
					'#ffffff', // mading four ekstra box overlay text color 81
					'#ffffff', // mading four ekstra box overlay link color 82
					'#f7f7f7', // mading four ekstra box bg color 83
					'#888888', // mading four ekstra box text color 84
					'#555555', // mading four ekstra box link color 85
					'#65bd77', // mading four ekstra box button bg 86
					'#ffffff', // mading four ekstra box button color 87
					'#222222', // mading home agenda bg color 88
					'#65bd77', // mading home agenda head color 89
					'#65bd77', // mading home agenda date color 90
					'#ffffff', // mading home agenda title color 91
					'#ffffff', // mading galeri home bg color 92
					'#65bd77', // mading galeri home box bg color 93
					'#ffffff', // mading galeri home box text color 94
					'#222222', // mading quotes home bg color 95
					'#ffffff', // mading quotes home text color 96
					'#eeeeee', // mading quotes home head color 97
					'#ffffff', // mading home slider guru bg color 98
					'#65bd77', // mading home slider guru head color 99
					'#222222', // mading home slider guru aksen color 100
					'#ffffff', // mading home video bg color 101
					'#65bd77', // mading home video head color 102
					'#222222', // mading home video aksen color 103
					'#4a9c6e', // mading single pos heading color 104
					'#000000', // mading related pos bg color 105
					'#ffffff', // mading related pos text color 106
					'#ffffff', // mading related pos link color 107
					'#65bd77', // mading pagination bg color 108
					'#ffffff', // mading pagination text color 109
					'#222222', // mading pagination altif bg color 110
		            '#ffffff', // mading pagination aktif text color 111
		            '#eeeeee', // mading footer bg color 112
		            '#555555', // mading footer text color 113
		            '#333333', // mading footer link color 114
		            '#222222', // mading footer to top bg color 115
		            '#65bd77', // mading footer to top text color 116
				),
			),
			'blue' => array(
				'label'  => __( 'Blue', 'mading' ),
				'colors' => array(
					'#ffffff', // mading body background 0
					'#ffffff', // mading wrapper background 1
					'#222222', // mading text global color 2
					'#0b82aa', // mading link global color 3
					'#0b82aa', // mading kontak head bg 4
					'#ffffff', // mading kontak head color 5 
					'#ffffff', // mading kontak head ikon bg 6
					'#0b82aa', // mading kontak head ikon color 7
					'#ffffff', // mading head menu bg color 8
					'#0b82aa', // mading head menu link color 9
					'#0b82aa', // mading head sub menu bg color 10
					'#ffffff', // mading head sub menu link color 11
					'#ffffff', // mading head sub menu hover bg color 12
					'#0b82aa', // mading head sub menu hover link color 13
					'#0b82aa', // mading head search box bg 14
					'#ffffff', // mading head search box input  bg 15
					'#0b82aa', // mading head search box input color 16
					'#222222', // mading head search box button bg 17
					'#ffffff', // mading head search box button color 18
					'#ffffff', // mading info sekolah background 19
					'#222222', // mading info sekolah text color 20
					'#3B5991', // mading info sekolah fb bg 21
					'#ffffff', // mading info sekolah fb color 22
					'#33bbff', // mading info sekolah tw bg 23
					'#ffffff', // mading info sekolah tw color 24
					'#ec2164', // mading info sekolah ig bg 25
					'#ffffff', // mading info sekolah ig color 26
					'#dd3333', // mading info sekolah yt bg 27
					'#ffffff', // mading info sekolah yt color 28
					'#ff9900', // mading info sekolah em bg 29
					'#ffffff', // mading info sekolah em color 30
					'#14c85a', // mading info sekolah wa bg 31
					'#ffffff', // mading info sekolah wa color 32
					'#0b82aa', // mading running text bg color 33
					'#ffffff', // mading running text text color 34
					'#222222', // mading running text link color 35
					'#003366', // mading running text date bg color 36
					'#ffffff', // mading running text date text color 37
					'#ffffff', // mading news and editorial bg 38
					'#0b82aa', // mading news span bg color 39
					'#ffffff', // mading news span text color 40
					'#000000', // mading news overlay bg color 41
					'#ffffff', // mading news overlay text color 42
					'#ffffff', // mading news overlay link color 43
					'#0b82aa', // mading editorial box bg 44
					'#ffffff', // mading editorial box link color 45
					'#ffffff', // mading editorial box aksen color 46
					'#ffffff', // mading four box bg color 47
					'#0b82aa', // mading four peng head color 48
					'#222222', // mading four peng head aksen color 49
					'#000000', // mading four peng box overlay bg color 50
					'#ffffff', // mading four peng box overlay text color 51
					'#ffffff', // mading four peng box overlay link color 52
					'#f7f7f7', // mading four peng box bg color 53
					'#888888', // mading four peng box text color 54
					'#555555', // mading four peng box link color 55
					'#0b82aa', // mading four peng box button bg 56
					'#ffffff', // mading four peng box button color 57
					'#0b82aa', // mading four blog head color 58
					'#222222', // mading four blog head aksen color 59
					'#000000', // mading four blog box overlay bg color 60
					'#ffffff', // mading four blog box overlay text color 61
					'#ffffff', // mading four blog box overlay link color 62
					'#f7f7f7', // mading four blog box bg color 63
					'#888888', // mading four blog box text color 64
					'#555555', // mading four blog box link color 65
					'#0b82aa', // mading four blog box button bg 66
					'#ffffff', // mading four blog box button color 67
					'#0b82aa', // mading four fasilitas head color 68
					'#222222', // mading four fasilitas head aksen color 69
					'#000000', // mading four fasilitas head overlay bg color 70
					'#ffffff', // mading four fasilitas head overlay text color 71
					'#ffffff', // mading four fasilitas head overlay link color 72
					'#f7f7f7', // mading four fasilitas box bg color 73
					'#888888', // mading four fasilitas box text color 74
					'#555555', // mading four fasilitas box link color 75
					'#0b82aa', // mading four fasilitas box button bg 76
					'#ffffff', // mading four fasilitas box button color 77
					'#0b82aa', // mading four ekstra head color 78
					'#222222', // mading four ekstra head aksen color 79
					'#000000', // mading four ekstra box overlay bg colorr 80
					'#ffffff', // mading four ekstra box overlay text color 81
					'#ffffff', // mading four ekstra box overlay link color 82
					'#f7f7f7', // mading four ekstra box bg color 83
					'#888888', // mading four ekstra box text color 84
					'#555555', // mading four ekstra box link color 85
					'#0b82aa', // mading four ekstra box button bg 86
					'#ffffff', // mading four ekstra box button color 87
					'#222222', // mading home agenda bg color 88
					'#33bbff', // mading home agenda head color 89
					'#33bbff', // mading home agenda date color 90
					'#ffffff', // mading home agenda title color 91
					'#ffffff', // mading galeri home bg color 92
					'#0b82aa', // mading galeri home box bg color 93
					'#ffffff', // mading galeri home box text color 94
					'#222222', // mading quotes home bg color 95
					'#ffffff', // mading quotes home text color 96
					'#eeeeee', // mading quotes home head color 97
					'#ffffff', // mading home slider guru bg color 98
					'#0b82aa', // mading home slider guru head color 99
					'#222222', // mading home slider guru aksen color 100
					'#ffffff', // mading home video bg color 101
					'#0b82aa', // mading home video head color 102
					'#222222', // mading home video aksen color 103
					'#0b82aa', // mading single pos heading color 104
					'#000000', // mading related pos bg color 105
					'#ffffff', // mading related pos text color 106
					'#ffffff', // mading related pos link color 107
					'#0b82aa', // mading pagination bg color 108
					'#ffffff', // mading pagination text color 109
					'#222222', // mading pagination altif bg color 110
		            '#ffffff', // mading pagination aktif text color 111
		            '#0b82aa', // mading footer bg color 112
		            '#ffffff', // mading footer text color 113
		            '#ffffff', // mading footer link color 114
		            '#0b82aa', // mading footer to top bg color 115
		            '#ffffff', // mading footer to top text color 116
				),
			),
			'red' => array(
				'label'  => __( 'Red', 'mading' ),
				'colors' => array(
					'#ffffff', // mading body background 0
					'#ffffff', // mading wrapper background 1
					'#222222', // mading text global color 2
					'#dd3333', // mading link global color 3
					'#222222', // mading kontak head bg 4
					'#ffffff', // mading kontak head color 5 
					'#222222', // mading kontak head ikon bg 6
					'#ffffff', // mading kontak head ikon color 7
					'#dd1111', // mading head menu bg color 8
					'#ffffff', // mading head menu link color 9
					'#222222', // mading head sub menu bg color 10
					'#ffffff', // mading head sub menu link color 11
					'#dd1111', // mading head sub menu hover bg color 12
					'#ffffff', // mading head sub menu hover link color 13
					'#222222', // mading head search box bg 14
					'#eeeeee', // mading head search box input  bg 15
					'#222222', // mading head search box input color 16
					'#dd1111', // mading head search box button bg 17
					'#ffffff', // mading head search box button color 18
					'#ffffff', // mading info sekolah background 19
					'#222222', // mading info sekolah text color 20
					'#dd1111', // mading info sekolah fb bg 21
					'#ffffff', // mading info sekolah fb color 22
					'#dd1111', // mading info sekolah tw bg 23
					'#ffffff', // mading info sekolah tw color 24
					'#dd1111', // mading info sekolah ig bg 25
					'#ffffff', // mading info sekolah ig color 26
					'#dd1111', // mading info sekolah yt bg 27
					'#ffffff', // mading info sekolah yt color 28
					'#dd1111', // mading info sekolah em bg 29
					'#ffffff', // mading info sekolah em color 30
					'#dd1111', // mading info sekolah wa bg 31
					'#ffffff', // mading info sekolah wa color 32
					'#222222', // mading running text bg color 33
					'#ffffff', // mading running text text color 34
					'#ffcc00', // mading running text link color 35
					'#dd1111', // mading running text date bg color 36
					'#ffffff', // mading running text date text color 37
					'#ffffff', // mading news and editorial bg 38
					'#dd1111', // mading news span bg color 39
					'#ffffff', // mading news span text color 40
					'#000000', // mading news overlay bg color 41
					'#ffffff', // mading news overlay text color 42
					'#ffffff', // mading news overlay link color 43
					'#222222', // mading editorial box bg 44
					'#ffffff', // mading editorial box link color 45
					'#dd1111', // mading editorial box aksen color 46
					'#ffffff', // mading four box bg color 47
					'#222222', // mading four peng head color 48
					'#dd1111', // mading four peng head aksen color 49
					'#000000', // mading four peng box overlay bg color 50
					'#ffffff', // mading four peng box overlay text color 51
					'#ffffff', // mading four peng box overlay link color 52
					'#f7f7f7', // mading four peng box bg color 53
					'#888888', // mading four peng box text color 54
					'#555555', // mading four peng box link color 55
					'#dd1111', // mading four peng box button bg 56
					'#ffffff', // mading four peng box button color 57
					'#222222', // mading four blog head color 58
					'#dd1111', // mading four blog head aksen color 59
					'#000000', // mading four blog box overlay bg color 60
					'#ffffff', // mading four blog box overlay text color 61
					'#ffffff', // mading four blog box overlay link color 62
					'#f7f7f7', // mading four blog box bg color 63
					'#888888', // mading four blog box text color 64
					'#555555', // mading four blog box link color 65
					'#dd1111', // mading four blog box button bg 66
					'#ffffff', // mading four blog box button color 67
					'#222222', // mading four fasilitas head color 68
					'#dd1111', // mading four fasilitas head aksen color 69
					'#000000', // mading four fasilitas head overlay bg color 70
					'#ffffff', // mading four fasilitas head overlay text color 71
					'#ffffff', // mading four fasilitas head overlay link color 72
					'#f7f7f7', // mading four fasilitas box bg color 73
					'#888888', // mading four fasilitas box text color 74
					'#555555', // mading four fasilitas box link color 75
					'#dd1111', // mading four fasilitas box button bg 76
					'#ffffff', // mading four fasilitas box button color 77
					'#222222', // mading four ekstra head color 78
					'#dd1111', // mading four ekstra head aksen color 79
					'#000000', // mading four ekstra box overlay bg colorr 80
					'#ffffff', // mading four ekstra box overlay text color 81
					'#ffffff', // mading four ekstra box overlay link color 82
					'#f7f7f7', // mading four ekstra box bg color 83
					'#888888', // mading four ekstra box text color 84
					'#555555', // mading four ekstra box link color 85
					'#dd1111', // mading four ekstra box button bg 86
					'#ffffff', // mading four ekstra box button color 87
					'#dd1111', // mading home agenda bg color 88
					'#ffffff', // mading home agenda head color 89
					'#eeeeee', // mading home agenda date color 90
					'#ffffff', // mading home agenda title color 91
					'#ffffff', // mading galeri home bg color 92
					'#222222', // mading galeri home box bg color 93
					'#ffffff', // mading galeri home box text color 94
					'#222222', // mading quotes home bg color 95
					'#ffffff', // mading quotes home text color 96
					'#eeeeee', // mading quotes home head color 97
					'#ffffff', // mading home slider guru bg color 98
					'#222222', // mading home slider guru head color 99
					'#dd1111', // mading home slider guru aksen color 100
					'#ffffff', // mading home video bg color 101
					'#222222', // mading home video head color 102
					'#dd1111', // mading home video aksen color 103
					'#222222', // mading single pos heading color 104
					'#000000', // mading related pos bg color 105
					'#ffffff', // mading related pos text color 106
					'#ffffff', // mading related pos link color 107
					'#555555', // mading pagination bg color 108
					'#ffffff', // mading pagination text color 109
					'#222222', // mading pagination altif bg color 110
		            '#ffffff', // mading pagination aktif text color 111
		            '#222222', // mading footer bg color 112
		            '#cccccc', // mading footer text color 113
		            '#dddddd', // mading footer link color 114
		            '#dd1111', // mading footer to top bg color 115
		            '#ffffff', // mading footer to top text color 116
				),
			),
			'forest' => array(
				'label'  => __( 'Forest', 'mading' ),
				'colors' => array(
					'#ffffff', // mading body background 0
					'#ffffff', // mading wrapper background 1
					'#222222', // mading text global color 2
					'#059605', // mading link global color 3
					'#222222', // mading kontak head bg 4
					'#ffffff', // mading kontak head color 5 
					'#222222', // mading kontak head ikon bg 6
					'#ffffff', // mading kontak head ikon color 7
					'#059605', // mading head menu bg color 8
					'#ffffff', // mading head menu link color 9
					'#222222', // mading head sub menu bg color 10
					'#ffffff', // mading head sub menu link color 11
					'#059605', // mading head sub menu hover bg color 12
					'#ffffff', // mading head sub menu hover link color 13
					'#222222', // mading head search box bg 14
					'#eeeeee', // mading head search box input  bg 15
					'#222222', // mading head search box input color 16
					'#059605', // mading head search box button bg 17
					'#ffffff', // mading head search box button color 18
					'#ffffff', // mading info sekolah background 19
					'#222222', // mading info sekolah text color 20
					'#059605', // mading info sekolah fb bg 21
					'#ffffff', // mading info sekolah fb color 22
					'#059605', // mading info sekolah tw bg 23
					'#ffffff', // mading info sekolah tw color 24
					'#059605', // mading info sekolah ig bg 25
					'#ffffff', // mading info sekolah ig color 26
					'#059605', // mading info sekolah yt bg 27
					'#ffffff', // mading info sekolah yt color 28
					'#059605', // mading info sekolah em bg 29
					'#ffffff', // mading info sekolah em color 30
					'#059605', // mading info sekolah wa bg 31
					'#ffffff', // mading info sekolah wa color 32
					'#115511', // mading running text bg color 33
					'#ffffff', // mading running text text color 34
					'#88cc00', // mading running text link color 35
					'#059605', // mading running text date bg color 36
					'#ffffff', // mading running text date text color 37
					'#ffffff', // mading news and editorial bg 38
					'#059605', // mading news span bg color 39
					'#ffffff', // mading news span text color 40
					'#222222', // mading news overlay bg color 41
					'#ffffff', // mading news overlay text color 42
					'#ffffff', // mading news overlay link color 43
					'#059605', // mading editorial box bg 44
					'#ffffff', // mading editorial box link color 45
					'#222222', // mading editorial box aksen color 46
					'#059605', // mading four box bg color 47
					'#ffffff', // mading four peng head color 48
					'#88cc00', // mading four peng head aksen color 49
					'#ffffff', // mading four peng box overlay bg color 50
					'#059605', // mading four peng box overlay text color 51
					'#222222', // mading four peng box overlay link color 52
					'#ffffff', // mading four peng box bg color 53
					'#059605', // mading four peng box text color 54
					'#444444', // mading four peng box link color 55
					'#059605', // mading four peng box button bg 56
					'#ffffff', // mading four peng box button color 57
					'#ffffff', // mading four blog head color 58
					'#88cc00', // mading four blog head aksen color 59
					'#ffffff', // mading four blog box overlay bg color 60
					'#059605', // mading four blog box overlay text color 61
					'#222222', // mading four blog box overlay link color 62
					'#ffffff', // mading four blog box bg color 63
					'#059605', // mading four blog box text color 64
					'#444444', // mading four blog box link color 65
					'#059605', // mading four blog box button bg 66
					'#ffffff', // mading four blog box button color 67
					'#ffffff', // mading four fasilitas head color 68
					'#88cc00', // mading four fasilitas head aksen color 69
					'#ffffff', // mading four fasilitas head overlay bg color 70
					'#059605', // mading four fasilitas head overlay text color 71
					'#222222', // mading four fasilitas head overlay link color 72
					'#ffffff', // mading four fasilitas box bg color 73
					'#059605', // mading four fasilitas box text color 74
					'#444444', // mading four fasilitas box link color 75
					'#059605', // mading four fasilitas box button bg 76
					'#ffffff', // mading four fasilitas box button color 77
					'#ffffff', // mading four ekstra head color 78
					'#88cc00', // mading four ekstra head aksen color 79
					'#ffffff', // mading four ekstra box overlay bg colorr 80
					'#059605', // mading four ekstra box overlay text color 81
					'#222222', // mading four ekstra box overlay link color 82
					'#ffffff', // mading four ekstra box bg color 83
					'#059605', // mading four ekstra box text color 84
					'#444444', // mading four ekstra box link color 85
					'#059605', // mading four ekstra box button bg 86
					'#ffffff', // mading four ekstra box button color 87
					'#222222', // mading home agenda bg color 88
					'#71e671', // mading home agenda head color 89
					'#71e671', // mading home agenda date color 90
					'#ffffff', // mading home agenda title color 91
					'#ffffff', // mading galeri home bg color 92
					'#71e671', // mading galeri home box bg color 93
					'#ffffff', // mading galeri home box text color 94
					'#222222', // mading quotes home bg color 95
					'#ffffff', // mading quotes home text color 96
					'#71e671', // mading quotes home head color 97
					'#ffffff', // mading home slider guru bg color 98
					'#222222', // mading home slider guru head color 99
					'#059605', // mading home slider guru aksen color 100
					'#ffffff', // mading home video bg color 101
					'#222222', // mading home video head color 102
					'#059605', // mading home video aksen color 103
					'#222222', // mading single pos heading color 104
					'#000000', // mading related pos bg color 105
					'#ffffff', // mading related pos text color 106
					'#ffffff', // mading related pos link color 107
					'#059605', // mading pagination bg color 108
					'#ffffff', // mading pagination text color 109
					'#222222', // mading pagination altif bg color 110
		            '#ffffff', // mading pagination aktif text color 111
		            '#eeeeee', // mading footer bg color 112
		            '#333333', // mading footer text color 113
		            '#222222', // mading footer link color 114
		            '#059605', // mading footer to top bg color 115
		            '#ffffff', // mading footer to top text color 116
				),
			),
			'purple' => array(
				'label'  => __( 'Purple', 'mading' ),
				'colors' => array(
					'#ffffff', // mading body background 0
					'#ffffff', // mading wrapper background 1
					'#222222', // mading text global color 2
					'#7f1ba5', // mading link global color 3
					'#f7f7f7', // mading kontak head bg 4
					'#333333', // mading kontak head color 5 
					'#bb88bb', // mading kontak head ikon bg 6
					'#ffffff', // mading kontak head ikon color 7
					'#7f1ba5', // mading head menu bg color 8
					'#ffffff', // mading head menu link color 9
					'#222222', // mading head sub menu bg color 10
					'#ffffff', // mading head sub menu link color 11
					'#7f1ba5', // mading head sub menu hover bg color 12
					'#ffffff', // mading head sub menu hover link color 13
					'#eeeeee', // mading head search box bg 14
					'#cccccc', // mading head search box input  bg 15
					'#222222', // mading head search box input color 16
					'#7f1ba5', // mading head search box button bg 17
					'#ffffff', // mading head search box button color 18
					'#7f1ba5', // mading info sekolah background 19
					'#ffffff', // mading info sekolah text color 20
					'#ffffff', // mading info sekolah fb bg 21
					'#7f1ba5', // mading info sekolah fb color 22
					'#ffffff', // mading info sekolah tw bg 23
					'#7f1ba5', // mading info sekolah tw color 24
					'#ffffff', // mading info sekolah ig bg 25
					'#7f1ba5', // mading info sekolah ig color 26
					'#ffffff', // mading info sekolah yt bg 27
					'#7f1ba5', // mading info sekolah yt color 28
					'#ffffff', // mading info sekolah em bg 29
					'#7f1ba5', // mading info sekolah em color 30
					'#ffffff', // mading info sekolah wa bg 31
					'#7f1ba5', // mading info sekolah wa color 32
					'#ffffff', // mading running text bg color 33
					'#222222', // mading running text text color 34
					'#7f1ba5', // mading running text link color 35
					'#222222', // mading running text date bg color 36
					'#ffffff', // mading running text date text color 37
					'#7f1ba5', // mading news and editorial bg 38
					'#222222', // mading news span bg color 39
					'#ffffff', // mading news span text color 40
					'#222222', // mading news overlay bg color 41
					'#ffffff', // mading news overlay text color 42
					'#ffffff', // mading news overlay link color 43
					'#bb88bb', // mading editorial box bg 44
					'#ffffff', // mading editorial box link color 45
					'#ffffff', // mading editorial box aksen color 46
					'#ffffff', // mading four box bg color 47
					'#222222', // mading four peng head color 48
					'#7f1ba5', // mading four peng head aksen color 49
					'#7f1ba5', // mading four peng box overlay bg color 50
					'#ffffff', // mading four peng box overlay text color 51
					'#ffffff', // mading four peng box overlay link color 52
					'#f7f7f7', // mading four peng box bg color 53
					'#7f1ba5', // mading four peng box text color 54
					'#444444', // mading four peng box link color 55
					'#7f1ba5', // mading four peng box button bg 56
					'#ffffff', // mading four peng box button color 57
					'#222222', // mading four blog head color 58
					'#7f1ba5', // mading four blog head aksen color 59
					'#7f1ba5', // mading four blog box overlay bg color 60
					'#ffffff', // mading four blog box overlay text color 61
					'#ffffff', // mading four blog box overlay link color 62
					'#f7f7f7', // mading four blog box bg color 63
					'#7f1ba5', // mading four blog box text color 64
					'#444444', // mading four blog box link color 65
					'#7f1ba5', // mading four blog box button bg 66
					'#ffffff', // mading four blog box button color 67
					'#222222', // mading four fasilitas head color 68
					'#7f1ba5', // mading four fasilitas head aksen color 69
					'#7f1ba5', // mading four fasilitas head overlay bg color 70
					'#ffffff', // mading four fasilitas head overlay text color 71
					'#ffffff', // mading four fasilitas head overlay link color 72
					'#f7f7f7', // mading four fasilitas box bg color 73
					'#7f1ba5', // mading four fasilitas box text color 74
					'#444444', // mading four fasilitas box link color 75
					'#7f1ba5', // mading four fasilitas box button bg 76
					'#ffffff', // mading four fasilitas box button color 77
					'#222222', // mading four ekstra head color 78
					'#7f1ba5', // mading four ekstra head aksen color 79
					'#7f1ba5', // mading four ekstra box overlay bg colorr 80
					'#ffffff', // mading four ekstra box overlay text color 81
					'#ffffff', // mading four ekstra box overlay link color 82
					'#f7f7f7', // mading four ekstra box bg color 83
					'#7f1ba5', // mading four ekstra box text color 84
					'#444444', // mading four ekstra box link color 85
					'#7f1ba5', // mading four ekstra box button bg 86
					'#ffffff', // mading four ekstra box button color 87
					'#222222', // mading home agenda bg color 88
					'#ffffff', // mading home agenda head color 89
					'#bb88bb', // mading home agenda date color 90
					'#ffffff', // mading home agenda title color 91
					'#ffffff', // mading galeri home bg color 92
					'#ffffff', // mading galeri home box bg color 93
					'#7f1ba5', // mading galeri home box text color 94
					'#222222', // mading quotes home bg color 95
					'#ffffff', // mading quotes home text color 96
					'#bb88bb', // mading quotes home head color 97
					'#ffffff', // mading home slider guru bg color 98
					'#222222', // mading home slider guru head color 99
					'#7f1ba5', // mading home slider guru aksen color 100
					'#ffffff', // mading home video bg color 101
					'#222222', // mading home video head color 102
					'#7f1ba5', // mading home video aksen color 103
					'#222222', // mading single pos heading color 104
					'#7f1ba5', // mading related pos bg color 105
					'#ffffff', // mading related pos text color 106
					'#ffffff', // mading related pos link color 107
					'#7f1ba5', // mading pagination bg color 108
					'#ffffff', // mading pagination text color 109
					'#222222', // mading pagination altif bg color 110
		            '#ffffff', // mading pagination aktif text color 111
		            '#eeeeee', // mading footer bg color 112
		            '#333333', // mading footer text color 113
		            '#222222', // mading footer link color 114
		            '#222222', // mading footer to top bg color 115
		            '#ffffff', // mading footer to top text color 116
				),
			),
			'orange' => array(
				'label'  => __( 'Orange', 'mading' ),
				'colors' => array(
					'#ffffff', // mading body background 0
					'#ffffff', // mading wrapper background 1
					'#222222', // mading text global color 2
					'#ff9900', // mading link global color 3
					'#222222', // mading kontak head bg 4
					'#ffffff', // mading kontak head color 5 
					'#ff9900', // mading kontak head ikon bg 6
					'#ffffff', // mading kontak head ikon color 7
					'#ff9900', // mading head menu bg color 8
					'#ffffff', // mading head menu link color 9
					'#222222', // mading head sub menu bg color 10
					'#ffffff', // mading head sub menu link color 11
					'#ff9900', // mading head sub menu hover bg color 12
					'#ffffff', // mading head sub menu hover link color 13
					'#222222', // mading head search box bg 14
					'#555555', // mading head search box input  bg 15
					'#ffffff', // mading head search box input color 16
					'#ff9900', // mading head search box button bg 17
					'#ffffff', // mading head search box button color 18
					'#222222', // mading info sekolah background 19
					'#ff9900', // mading info sekolah text color 20
					'#ff9900', // mading info sekolah fb bg 21
					'#ffffff', // mading info sekolah fb color 22
					'#0fe327', // mading info sekolah tw bg 23
					'#ffffff', // mading info sekolah tw color 24
					'#33bbff', // mading info sekolah ig bg 25
					'#ffffff', // mading info sekolah ig color 26
					'#003366', // mading info sekolah yt bg 27
					'#ffffff', // mading info sekolah yt color 28
					'#dc0fe3', // mading info sekolah em bg 29
					'#ffffff', // mading info sekolah em color 30
					'#dd3333', // mading info sekolah wa bg 31
					'#ffffff', // mading info sekolah wa color 32
					'#ff9900', // mading running text bg color 33
					'#ffffff', // mading running text text color 34
					'#333333', // mading running text link color 35
					'#222222', // mading running text date bg color 36
					'#ffffff', // mading running text date text color 37
					'#eeeeee', // mading news and editorial bg 38
					'#222222', // mading news span bg color 39
					'#ffffff', // mading news span text color 40
					'#222222', // mading news overlay bg color 41
					'#ffffff', // mading news overlay text color 42
					'#ffffff', // mading news overlay link color 43
					'#ff9900', // mading editorial box bg 44
					'#ffffff', // mading editorial box link color 45
					'#222222', // mading editorial box aksen color 46
					'#ffffff', // mading four box bg color 47
					'#222222', // mading four peng head color 48
					'#ff9900', // mading four peng head aksen color 49
					'#222222', // mading four peng box overlay bg color 50
					'#ffffff', // mading four peng box overlay text color 51
					'#ffffff', // mading four peng box overlay link color 52
					'#f7f7f7', // mading four peng box bg color 53
					'#222222', // mading four peng box text color 54
					'#444444', // mading four peng box link color 55
					'#222222', // mading four peng box button bg 56
					'#ffffff', // mading four peng box button color 57
					'#222222', // mading four blog head color 58
					'#ff9900', // mading four blog head aksen color 59
					'#222222', // mading four blog box overlay bg color 60
					'#ffffff', // mading four blog box overlay text color 61
					'#ffffff', // mading four blog box overlay link color 62
					'#222222', // mading four blog box bg color 63
					'#ffffff', // mading four blog box text color 64
					'#dddddd', // mading four blog box link color 65
					'#ffcc00', // mading four blog box button bg 66
					'#222222', // mading four blog box button color 67
					'#222222', // mading four fasilitas head color 68
					'#ff9900', // mading four fasilitas head aksen color 69
					'#222222', // mading four fasilitas head overlay bg color 70
					'#ffffff', // mading four fasilitas head overlay text color 71
					'#ffffff', // mading four fasilitas head overlay link color 72
					'#f7f7f7', // mading four fasilitas box bg color 73
					'#222222', // mading four fasilitas box text color 74
					'#444444', // mading four fasilitas box link color 75
					'#222222', // mading four fasilitas box button bg 76
					'#ffffff', // mading four fasilitas box button color 77
					'#222222', // mading four ekstra head color 78
					'#ff9900', // mading four ekstra head aksen color 79
					'#222222', // mading four ekstra box overlay bg colorr 80
					'#ffffff', // mading four ekstra box overlay text color 81
					'#ffffff', // mading four ekstra box overlay link color 82
					'#222222', // mading four ekstra box bg color 83
					'#ffffff', // mading four ekstra box text color 84
					'#dddddd', // mading four ekstra box link color 85
					'#ffcc00', // mading four ekstra box button bg 86
					'#222222', // mading four ekstra box button color 87
					'#222222', // mading home agenda bg color 88
					'#ffffff', // mading home agenda head color 89
					'#ffcc00', // mading home agenda date color 90
					'#ffffff', // mading home agenda title color 91
					'#ffffff', // mading galeri home bg color 92
					'#222222', // mading galeri home box bg color 93
					'#ffffff', // mading galeri home box text color 94
					'#222222', // mading quotes home bg color 95
					'#ffffff', // mading quotes home text color 96
					'#ff9900', // mading quotes home head color 97
					'#ffffff', // mading home slider guru bg color 98
					'#222222', // mading home slider guru head color 99
					'#ff9900', // mading home slider guru aksen color 100
					'#ffffff', // mading home video bg color 101
					'#222222', // mading home video head color 102
					'#ff9900', // mading home video aksen color 103
					'#222222', // mading single pos heading color 104
					'#222222', // mading related pos bg color 105
					'#ff9900', // mading related pos text color 106
					'#ffffff', // mading related pos link color 107
					'#666666', // mading pagination bg color 108
					'#ffffff', // mading pagination text color 109
					'#222222', // mading pagination altif bg color 110
		            '#ffffff', // mading pagination aktif text color 111
		            '#eeeeee', // mading footer bg color 112
		            '#222222', // mading footer text color 113
		            '#444444', // mading footer link color 114
		            '#222222', // mading footer to top bg color 115
		            '#dddddd', // mading footer to top text color 116
				),
			),
			'blend' => array(
				'label'  => __( 'Random Mix', 'mading' ),
				'colors' => array(
					'#ffffff', // mading body background 0
					'#ffffff', // mading wrapper background 1
					'#666666', // mading text global color 2
					'#ea4c89', // mading link global color 3
					'#111111', // mading kontak head bg 4
					'#ea4c89', // mading kontak head color 5 
					'#111111', // mading kontak head ikon bg 6
					'#ffffff', // mading kontak head ikon color 7
					'#ffffff', // mading head menu bg color 8
					'#444444', // mading head menu link color 9
					'#ffb9d4', // mading head sub menu bg color 10
					'#666666', // mading head sub menu link color 11
					'#ffffff', // mading head sub menu hover bg color 12
					'#444444', // mading head sub menu hover link color 13
					'#ea4c89', // mading head search box bg 14
					'#ffffff', // mading head search box input  bg 15
					'#444444', // mading head search box input color 16
					'#ffffff', // mading head search box button bg 17
					'#ea4c89', // mading head search box button color 18
					'#ffffff', // mading info sekolah background 19
					'#333333', // mading info sekolah text color 20
					'#3B5991', // mading info sekolah fb bg 21
					'#ffffff', // mading info sekolah fb color 22
					'#33bbff', // mading info sekolah tw bg 23
					'#ffffff', // mading info sekolah tw color 24
					'#ec2164', // mading info sekolah ig bg 25
					'#ffffff', // mading info sekolah ig color 26
					'#dd3333', // mading info sekolah yt bg 27
					'#ffffff', // mading info sekolah yt color 28
					'#ffcc33', // mading info sekolah em bg 29
					'#ffffff', // mading info sekolah em color 30
					'#14c85a', // mading info sekolah wa bg 31
					'#ffffff', // mading info sekolah wa color 32
					'#ffffff', // mading running text bg color 33
					'#333333', // mading running text text color 34
					'#dd3333', // mading running text link color 35
					'#14c85a', // mading running text date bg color 36
					'#ffffff', // mading running text date text color 37
					'#eeeeee', // mading news and editorial bg 38
					'#222222', // mading news span bg color 39
					'#ffffff', // mading news span text color 40
					'#222222', // mading news overlay bg color 41
					'#ffffff', // mading news overlay text color 42
					'#ffffff', // mading news overlay link color 43
					'#222222', // mading editorial box bg 44
					'#ffffff', // mading editorial box link color 45
					'#222222', // mading editorial box aksen color 46
					'#ffffff', // mading four box bg color 47
					'#8b9e70', // mading four peng head color 48
					'#333333', // mading four peng head aksen color 49
					'#333333', // mading four peng box overlay bg color 50
					'#ffffff', // mading four peng box overlay text color 51
					'#ffffff', // mading four peng box overlay link color 52
					'#8b9e70', // mading four peng box bg color 53
					'#ffffff', // mading four peng box text color 54
					'#ffffff', // mading four peng box link color 55
					'#ffffff', // mading four peng box button bg 56
					'#8b9e70', // mading four peng box button color 57
					'#874ab5', // mading four blog head color 58
					'#333333', // mading four blog head aksen color 59
					'#333333', // mading four blog box overlay bg color 60
					'#ffffff', // mading four blog box overlay text color 61
					'#ffffff', // mading four blog box overlay link color 62
					'#874ab5', // mading four blog box bg color 63
					'#ffffff', // mading four blog box text color 64
					'#ffffff', // mading four blog box link color 65
					'#ffffff', // mading four blog box button bg 66
					'#874ab5', // mading four blog box button color 67
					'#ffbc0f', // mading four fasilitas head color 68
					'#222222', // mading four fasilitas head aksen color 69
					'#222222', // mading four fasilitas head overlay bg color 70
					'#ffffff', // mading four fasilitas head overlay text color 71
					'#ffffff', // mading four fasilitas head overlay link color 72
					'#ffbc0f', // mading four fasilitas box bg color 73
					'#ffffff', // mading four fasilitas box text color 74
					'#ffffff', // mading four fasilitas box link color 75
					'#222222', // mading four fasilitas box button bg 76
					'#ffffff', // mading four fasilitas box button color 77
					'#ea4c89', // mading four ekstra head color 78
					'#222222', // mading four ekstra head aksen color 79
					'#222222', // mading four ekstra box overlay bg colorr 80
					'#ffffff', // mading four ekstra box overlay text color 81
					'#ffffff', // mading four ekstra box overlay link color 82
					'#ea4c89', // mading four ekstra box bg color 83
					'#ffffff', // mading four ekstra box text color 84
					'#ffffff', // mading four ekstra box link color 85
					'#ffffff', // mading four ekstra box button bg 86
					'#222222', // mading four ekstra box button color 87
					'#ffffff', // mading home agenda bg color 88
					'#874ab5', // mading home agenda head color 89
					'#333333', // mading home agenda date color 90
					'#ea4c89', // mading home agenda title color 91
					'#ffffff', // mading galeri home bg color 92
					'#ffbc0f', // mading galeri home box bg color 93
					'#ffffff', // mading galeri home box text color 94
					'#ea4c89', // mading quotes home bg color 95
					'#ffffff', // mading quotes home text color 96
					'#222222', // mading quotes home head color 97
					'#ffffff', // mading home slider guru bg color 98
					'#222222', // mading home slider guru head color 99
					'#ff9900', // mading home slider guru aksen color 100
					'#222222', // mading home video bg color 101
					'#ffffff', // mading home video head color 102
					'#ea4c89', // mading home video aksen color 103
					'#222222', // mading single pos heading color 104
					'#222222', // mading related pos bg color 105
					'#ffffff', // mading related pos text color 106
					'#ffffff', // mading related pos link color 107
					'#ea4c89', // mading pagination bg color 108
					'#ffffff', // mading pagination text color 109
					'#555555', // mading pagination altif bg color 110
		            '#ffffff', // mading pagination aktif text color 111
		            '#ffffff', // mading footer bg color 112
		            '#222222', // mading footer text color 113
		            '#ea4c89', // mading footer link color 114
		            '#222222', // mading footer to top bg color 115
		            '#eeeeee', // mading footer to top text color 116
				),
			),
		)
	);
}
