<?php

namespace tws\widgets\barcode;

use Yii;
use yii\base\InvalidConfigException;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\web\JsExpression;
use yii\web\View;

/**
 * Class Barcode
 *
 * @link https://github.com/lindell/JsBarcode
 *
 * @author Tree Web Solutions <treewebsolutions.com@gmail.com>
 */
class Barcode extends \yii\widgets\InputWidget
{
	const FORMAT_AUTO = 'auto';
	const FORMAT_CODE128 = 'CODE128';
	const FORMAT_CODE128A = 'CODE128A';
	const FORMAT_CODE128B = 'CODE128B';
	const FORMAT_CODE128C = 'CODE128C';
	const FORMAT_EAN13 = 'EAN13';
	const FORMAT_EAN8 = 'EAN8';
	const FORMAT_UPC = 'UPC';
	const FORMAT_CODE39 = 'CODE39';
	const FORMAT_ITF14 = 'ITF14';
	const FORMAT_ITF = 'ITF';
	const FORMAT_MSI = 'MSI';
	const FORMAT_MSI10 = 'MSI10';
	const FORMAT_MSI11 = 'MSI11';
	const FORMAT_MSI1010 = 'MSI1010';
	const FORMAT_MSI1110 = 'MSI1110';
	const FORMAT_PHARMACODE = 'pharmacode';

	/**
	 * @var string The figure HTML tag name.
	 */
	public $figureTag = 'img';

	/**
	 * @var boolean Flag that indicates if the barcode figure is visible.
	 */
	public $figureInline = true;

	/**
	 * @var array The container options.
	 */
	public $containerOptions = [];

	/**
	 * @var array The figure options.
	 */
	public $figureOptions = [];

	/**
	 * @var array The barcode options.
	 */
	public $options = [];

	/**
	 * @var array The client (JS) options.
	 */
	public $clientOptions = [];

	/**
	 * @var array The client (JS) events.
	 */
	public $clientEvents = [];

	/**
	 * @var string The client (JS) selector.
	 */
	private $_clientSelector;

	/**
	 * @var string The global widget JS hash variable.
	 */
	private $_hashVar;

	/**
	 * @inheritdoc
	 * @throws \yii\base\InvalidConfigException
	 */
	public function init()
	{
		parent::init();

		if (empty($this->figureTag)) {
			throw new InvalidConfigException('The "figureTag" property must be a non-empty string.');
		}
		if ($this->hasModel()) {
			$this->value = $this->model->{$this->attribute};
		}

		$this->setupProperties();
		$this->registerAssets();
	}

	/**
	 * @inheritdoc
	 */
	public function run()
	{
		$content = [];

		$content[] = Html::beginTag('div', $this->containerOptions);
		$content[] = $this->renderInputHtml('text');
		if ($this->figureInline === true) {
			$content[] = Html::tag($this->figureTag, null, $this->figureOptions);
		}
		$content[] = Html::endTag('div');

		return implode("\n", $content);
	}

	/**
	 * Gets the client selector.
	 *
	 * @return string
	 */
	public function getClientSelector()
	{
		if (!$this->_clientSelector) {
			$this->_clientSelector = '#' . $this->getId();
		}
		return $this->_clientSelector;
	}

	/**
	 * Gets the hash variable.
	 *
	 * @return string
	 */
	public function getHashVar()
	{
		if (!$this->_hashVar) {
			$this->_hashVar = 'barcode_' . hash('crc32', $this->buildClientOptions());
		}
		return $this->_hashVar;
	}

	/**
	 * Sets the widget properties.
	 */
	protected function setupProperties()
	{
		// Merge input options
		$this->options = array_merge([
			'class' => 'form-control',
			'autocomplete' => 'off',
			'data' => [
				'barcode-options' => $this->getHashVar(),
			],
		], $this->options);
		if (isset($this->options['id'])) {
			$this->setId($this->options['id']);
		}

		// Merge container options
		$this->containerOptions = array_merge([
			'id' => $this->getId() . '-container',
			'class' => 'barcode-container',
		], $this->containerOptions);

		// Merge figure options
		$this->figureOptions = array_merge([
			'id' => $this->getId() . '-figure',
			'class' => 'barcode-figure',
		], $this->figureOptions);

		// Force default CSS classes
		Html::addCssClass($this->containerOptions, 'barcode-container');
		Html::addCssClass($this->figureOptions, 'barcode-figure');
		Html::addCssClass($this->options, 'barcode-input');
	}

	/**
	 * Builds the client options.
	 *
	 * @return string
	 */
	protected function buildClientOptions()
	{
		$this->clientOptions = array_merge([
			'value' => $this->value,
			'figureTag' => $this->figureTag,
		], $this->clientOptions);

		return Json::encode($this->clientOptions);
	}

	/**
	 * Registers the widget assets.
	 */
	protected function registerAssets()
	{
		$view = $this->getView();

		// Register assets
		BarcodeAsset::register($view);

		// Register widget hash JavaScript variable
		$view->registerJs("var {$this->getHashVar()} = {$this->buildClientOptions()};", View::POS_HEAD);

		// Build client script
		$js = "jQuery('{$this->getClientSelector()}').yiiBarcode({$this->getHashVar()})";

		// Build client events
		if (!empty($this->clientEvents)) {
			foreach ($this->clientEvents as $clientEvent => $eventHandler) {
				if (!($eventHandler instanceof JsExpression)) {
					$eventHandler = new JsExpression($eventHandler);
				}
				$js .= ".on('{$clientEvent}', {$eventHandler})";
			}
		}

		// Register widget JavaScript
		$view->registerJs("{$js};");
	}
}
