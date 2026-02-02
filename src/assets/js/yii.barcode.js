(function ($, window, document, undefined) {
	/**
	 * Constants
	 * @constant {String} PLUGIN_NAME
	 * @constant {String} PLUGIN_VERSION
	 * @constant {String} DATA_KEY
	 * @constant {Object} DEFAULTS
	 */
	var PLUGIN_NAME = 'yiiBarcode',
		PLUGIN_VERSION = '1.0.0',
		EVENT_NS = '.' + PLUGIN_NAME,
		DATA_KEY = 'plugin_' + PLUGIN_NAME,
		DEFAULTS = {
			value: null,
			figureTag: 'img',

			onInit: function () {},
			onDestroy: function () {},
			onRender: function (jsBarcode, $figure) {}
		};

	/**
	 * Plugin
	 *
	 * @param element
	 * @param options
	 * @param metadata
	 * @constructor
	 */
	var Plugin = function (element, options, metadata) {
		if (!element) {
			console.error('[' + PLUGIN_NAME + ']: DOM element is missing');
			return;
		}
		this.element = element;
		this.options = $.extend({}, DEFAULTS, options, metadata);
		this.init();
	};

	/**
	 * Initialization.
	 */
	Plugin.prototype.init = function () {
		this._cacheElements();
		this._bindEvents();
		this.renderBarcode(this.options.value, this.options);
		this._hook('onInit');
	};

	/**
	 * Caches DOM Elements.
	 *
	 * @private
	 */
	Plugin.prototype._cacheElements = function () {
		this.$window = $(window);
		this.$document = $(document);
		this.$body = $(document.body);
		this.$element = $(this.element);
		this.$container = this.$element.closest('.barcode-container');
		this.$figure = this.$container.find('.barcode-figure');
		if (!this.$figure.length) {
			this.$figure = $('<' + this.options.figureTag + '/>', {
				'class': 'barcode-figure'
			});
		}
	};

	/**
	 * Binds Events.
	 *
	 * @private
	 */
	Plugin.prototype._bindEvents = function () {
		this.$element.on('input' + EVENT_NS + ' ' + 'change' + EVENT_NS, this._onInputChange.bind(this));
	};

	/**
	 * Handles input control change event.
	 *
	 * @param e
	 * @private
	 */
	Plugin.prototype._onInputChange = function (e) {
		var $target = $(e.currentTarget),
			value = $target.val();

		this.$figure.toggle(value.length > 0);
		this.renderBarcode(value);
	};

	/**
	 * Renders the barcode.
	 *
	 * @param value
	 * @param options
	 */
	Plugin.prototype.renderBarcode = function (value, options) {
		if (!options) {
			options = this.options;
		}
		this.jsBarcode = this.$figure.JsBarcode(value, options);
		this._hook('onRender', value, this.$figure, this.jsBarcode);
	};

	/**
	 * Hooks callbacks and custom events.
	 *
	 * @access private
	 * @param [arguments]
	 */
	Plugin.prototype._hook = function () {
		var args = Array.prototype.slice.call(arguments),
			hookName = args.shift(),
			eventName = '';

		if (hookName.substr(0, 2) === 'on') {
			eventName = hookName.slice(2).charAt(0).toLowerCase() + hookName.slice(3);
		} else {
			eventName = hookName.charAt(0).toLowerCase() + hookName.slice(1);
		}
		eventName += EVENT_NS;

		// Execute the callback
		if (typeof this.options[hookName] === 'function') {
			this.options[hookName].apply(this.element, args);
		}

		// Create a new event
		var event = $.Event(eventName, {
			target: this.element
		});
		// Trigger the event
		this.$element.trigger(event, args);
	};

	/**
	 * Gets or sets a property.
	 *
	 * @access public
	 * @param {String} key
	 * @param {String} val
	 */
	Plugin.prototype.option = function (key, val) {
		if (val) {
			this.options[key] = val;
		} else {
			return this.options[key];
		}
	};

	/**
	 * Destroys the plugin instance.
	 *
	 * @public
	 */
	Plugin.prototype.destroy = function () {
		this._hook('onDestroy');
		this.$window.off(EVENT_NS);
		this.$document.off(EVENT_NS);
		this.$element.off(EVENT_NS);
		this.$element.removeData(DATA_KEY);
	};

	/**
	 * Plugin definition
	 * @function external "jQuery.fn".yiiBarcode
	 */
	$.fn[PLUGIN_NAME] = function (options) {
		var args = arguments;

		if (!options || typeof options === 'object') {
			return this.each(function () {
				if (!$.data(this, DATA_KEY)) {
					var metadata = $(this).data();
					$.data(this, DATA_KEY, new Plugin(this, options, metadata));
				}
			});
		} else if (typeof args[0] === 'string') {
			var methodName = args[0].replace('_', ''),
				returnVal;

			this.each(function () {
				var instance = $.data(this, DATA_KEY);

				if (instance && typeof instance[methodName] === 'function') {
					returnVal = instance[methodName].apply(instance, Array.prototype.slice.call(args, 1));
				} else {
					throw new Error('Could not call method "' + methodName + '" on jQuery.fn.' + PLUGIN_NAME);
				}
			});

			return (typeof returnVal !== 'undefined') ? returnVal : this;
		}
	};

	/**
	 * Expose global
	 */
	this[PLUGIN_NAME] = Plugin;

})(jQuery, window, document);
