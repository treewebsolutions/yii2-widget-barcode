<?php

namespace tws\widgets\barcode;

use yii\web\AssetBundle;

class BarcodeAsset extends AssetBundle
{
	/**
	 * @inheritdoc
	 */
	public $css = [
		'css/yii.barcode.css',
	];

	/**
	 * @inheritdoc
	 */
	public $js = [
		'js/JsBarcode.all.min.js',
		'js/yii.barcode.js',
	];

	/**
	 * @inheritdoc
	 */
	public $depends = [
		'yii\web\JqueryAsset',
	];

	/**
	 * @inheritdoc
	 */
	public function init()
	{
		parent::init();

		$this->sourcePath = __DIR__ . '/assets';
	}
}
