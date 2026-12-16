"use strict";
!(function (win) {
  var doc = win.document;

  var arry = [];

  var object = {};

  var toString = object.toString;

  var isObject = function (e) {
    var type = toString.call(e);
    return (
      type === "[object Object]" ||
      type === "[object Window]" ||
      type === "[object HTMLDocument]"
    );
  };

  var isString = function (e) {
    return typeof e === "string";
  }

  var isNumber = function (n) {
    return typeof n === "number";
  };

  var isArray = function (e) {
    return toString.call(e) === "[object Array]";
  };

  var isHTML = function (e) {
    var string = toString.call(e);
    return /html/i.test(string);
  };

  var isHTMLCollection = function(e) {
    return toString.call(e) === '[object HTMLCollection]' || toString.call(e) === '[object NodeList]';
  }

  var slice = function (e) {
    return arry.slice.call(e);
  };

  var global = function (e) {
    return new global.fn.that(e);
  };

  global.fn = global.prototype = {
    constructor: global,
    length: 0,
    get: function (num) {
      var elem = isArray(this[0]) ? this[0] : this;

      if (num == null) {
        return this.getLength > 1 ? elem[0][0] : elem[0];
      }

      return num < 0 ? elem[num + elem.length] : elem[num];
    },
    getLength: function () {
      return isArray(this[0]) ? this[0].length : void 0;
    },
  };

  var rootGlobal,
    typeSelector = function (select, type) {
      return type.test(select);
    },
    that = (global.fn.that = function (selector, root) {
      var elem;

      if (!selector) {
        return this;
      }

      root = root || rootGlobal;
      if (isHTMLCollection(selector)) {
        elem = slice(selector);
        if (elem) {
          this[0] = elem;
          this.length = 1;
        }
        return this;
      }else if (isHTML(selector)) {
        elem = selector;
        if (elem) {
          this[0] = elem;
          this.length = 1;
        }
        return this;
      } else if (typeSelector(selector, /^#/)) {
        selector = selector.replace("#", "");
        elem = document.getElementById(selector);
        if (elem) {
          this[0] = elem;
          this.length = 1;
        }
        return this;
      } else if (isObject(selector)) {
        elem = selector;
        if (elem) {
          this[0] = elem;
          this.length = 1;
        }
        return this;
      } else if (isArray(selector)) {
        elem = slice(selector);
        if (elem) {
          this[0] = elem;
          this.length = 1;
        }
        return this;
      } else if (document.querySelectorAll(selector)) {
        elem = document.querySelectorAll(selector);
        if (elem) {
          this[0] = slice(elem);
          this.length = 1;
        }
        return this;
      } else if (doc.querySelector(selector)) {
        elem = doc.querySelector(selector);
        if (elem) {
          this[0] = elem;
          this.length = 1;
        }
        return this;
      }
    });

  that.prototype = global.fn;

  rootGlobal = global;

  global.extend = function (obj, property, bool) {
    var keys = [],
      length = 0,
      prototype = !bool ? obj.prototype : obj;

    for (var key in property) {
      if (property.hasOwnProperty(key)) {
        keys.push(key);
      }
    }

    for (; length < keys.length; ) {
      var value = property[keys[length]];
      var newkey = keys[length];

      prototype[newkey] = value;
      length++;
    }
  };

  global.extend(that, {
    sty: function (obj) {
      var elem = isArray(this[0]) ? this[0] : this;

      for (var i = 0; i < elem.length; i++) {
        if (isObject(obj)) {
          for (var key in obj) {
            if (obj.hasOwnProperty(key)) {
              elem[i].style[key] = obj[key];
            }
          }
        }
      }

      return this;
    },
    stySetProperty: function (obj) {
      var elem = isArray(this[0]) ? this[0] : this;

      for (var i = 0; i < elem.length; i++) {
        if (isObject(obj)) {
          for (var key in obj) {
            if (obj.hasOwnProperty(key)) {
              elem[i].style.setProperty(key, obj[key]);
            }
          }
        }
      }

      return this;
    },
    osp: function () {
      var elem = isArray(this[0]) ? this[0][0] : this[0];
      var types = ["parentNode", "parentElement"];
      var value;

      for (var i = 0, parent = elem[types[i]]; i < types.length; i++) {
        if (parent != null) {
          value = parent;
          i = 0;
          break;
        }
      }

      return global(value);
    },
    map: function (callback) {
      var elem = this[0];
      var array = [],
        length = elem.length;

      for (var i = 0; i < length; i++) {
        var response = callback.call(elem[i], elem[i], i, elem);
        array.push(response);
      }

      return array;
    },
    data: function (name, value) {
      var elem = isArray(this[0]) ? this[0][0] : this[0];
      var data = elem.dataset;
      if (name && isString(value)) {
        data[name] = value;
      } else if (name) {
        data = data[name];
      }

      return data || this;
    },
    getRect: function () {
      var elem = isArray(this[0]) ? this[0] : this;

      var array = [],
        length = elem.length;
      for (var i = 0; i < length; i++) {
        var getRect = elem[i].getBoundingClientRect();
        array.push(getRect);
      }

      return array.length > 0 && array.length != 1 ? array : array[0];
    },
    text: function (newText) {
      var elem = isArray(this[0]) ? this[0][0] : this[0];

      if (elem.tagName == ("TEXTAREA" || "INPUT")) {
        return newText != undefined ? (elem.value = newText) : elem.value;
      }
        if(newText) {
          (elem.innerText = newText)
          return this;
        }

        return elem.innerText;
      
    },
    html: function (html, add) {
      var elem = isArray(this[0]) ? this[0][0] : this[0];

      if (add) {
        elem.innerHTML += html;
      } else if (typeof html == "string") {
        elem.innerHTML = html;
      } else {
        return elem.innerHTML;
      }
      return this;
    },
    childs: function (index) {
      var elem = isArray(this[0]) ? this[0][0] : this[0];

      var childs = elem.children;

      if (isNumber(index)) {
        this[0] = childs[index];
        this.elem = childs[index];
        return this;
      }

      return slice(childs);
    },
    child: function (elemChild) {
      var elem = isArray(this[0]) ? this[0][0] : this[0];
      if (isObject(elemChild)) {
        elem.appendChild(elemChild.get(0));
      } else if (isHTML(elemChild)) {
        elem.appendChild(elemChild);
      }
      return this;
    },
    removeChild: function (elemChild) {
      var elem = isArray(this[0]) ? this[0][0] : this[0];
      if (isObject(elemChild)) {
        elem.removeChild(elemChild.get(0));
      } else if (isHTML(elemChild)) {
        elem.removeChild(elemChild);
      }
      return this;
    },
    appendBefore: function (elem) {
      var parent = isArray(this[0]) ? this[0][0] : this[0];

      elem = isArray(elem[0]) ? elem[0][0] : isObject(elem) ? elem[0] : elem;

      if (!isHTML(elem)) throw new Error("Param is not ELEMENT");

      global(parent).osp().get().insertBefore(elem, parent);
      return this;
    },
    appendAfter: function (elem) {
      var parent = isArray(this[0]) ? this[0][0] : this[0];
      elem = isArray(elem[0]) ? elem[0][0] : isObject(elem) ? elem[0] : elem;

      if (!isHTML(elem)) throw new Error("Param is not ELEMENT");
      
      global(parent).osp().get().insertBefore(elem, parent.nextSibling);
      return this;
    },
    each: function (callback) {
      var i = 0,
        obj = isArray(this[0]) ? this[0] : this;

      for (; i < obj.length; i++) {
        var item = obj[i];
        callback.call(item, item, i, obj);
      }
    },
    filter: function (callback) {
      var arry = isArray(this[0]) ? this[0] : this,
        length = arry.length;

      var otherArry = [];

      for (var i = 0; i < length; i++) {
        var resp = callback.call(arry[i], arry[i], i, arry);

        if (resp) {
          otherArry.push(arry[i]);
        }
      }

      return otherArry;
    },
    add: function (name) {
      var $elem = isArray(this[0]) ? this[0] : this;
      var i = 0,
        length = $elem.length;
      for (; i < length; i++) {
        var classList = $elem[i].classList;
        classList.add(name);
        if (i === length - 1) break;
      }
      return this;
    },
    query: function (name) {
      var elem = isArray(this[0]) ? this[0] : this;
      var arry = [];
      var length = elem.length;
      var query = function (queryElem, queryName) {
        return queryElem.querySelector(queryName);
      };
      if (length > 1) {
        for (var i = 0; i < length; i++) {
          var queryFinally = elem[i].querySelector(name);
          if (queryFinally != undefined) {
            arry.push(queryFinally);
          }
        }
        return global([arry]);
      } else {
        var resp = query(elem[0], name);
        if (resp) {
          return global([resp]);
        }
      }
    },
    remove: function (name) {
      var $elem = isArray(this[0]) ? this[0] : this;
      var i = 0,
        length = $elem.length;
      for (; i < length; i++) {
        var classList = $elem[i].classList;
        classList.remove(name);
        if (i < length - 1) break;
      }
      return this;
    },
    toggle: function (name) {
      var $elem = isArray(this[0]) ? this[0] : this;
      var i = 0,
        length = $elem.length;

      for (; i < length; ) {
        var elem = $elem[i],
          classname = elem.className;

        if (classname.includes(name)) {
          elem.classList.remove(name);
        } else {
          elem.classList.add(name);
        }
        i++;
      }
      return this;
    },
    clearClass: function () {
      for (
        var elem = isArray(this[0]) ? this[0] : this,
          i = 0,
          length = elem.length;
        i < length && ((elem[i].className = ""), !(i < length - 1));
        i++
      );
      return this;
    },
    event: function (name, callback, bool) {
      name = name.split(/\s/g);
      var _this = this;

      for(var i = 0; i < name.length; i++) {
        var nameFunction = name[i];
        _this.each(function () {
          addEvent(this, nameFunction, bool);
        });
      }

      function addEvent(elem, name, bool) {
        elem.addEventListener(
          name,
          function (e) {
            callback.call(_this, e);
          },
          bool
        );
      }
    },
    on: function (name, callback) {

      name = name.split(/\s/g);
      var _this = this;

      var fn = function (event) {
        callback.call(this, event);
      };

      for(var i = 0; i < name.length; i++) {
        var nameFunction = 'on' + name[i];
        _this.each(function () {
          this[nameFunction] = fn;
        });
      }
      
      return _this;
    },
    attr: function (name, value) {
      var elem = isArray(this[0]) ? this[0] : this;
      for (var i = 0; i < elem.length; i++) {
        elem[i].setAttribute(name, value);
      }
      return this;
    },
    getattr: function (NameAttr) {
      var elem = isArray(this[0]) ? this[0] : this;
      var arry = [];

      for (var i = 0; i < elem.length; i++) {
        var attr = elem[i].getAttribute(NameAttr);
        if (attr != undefined) {
          arry.push(attr);
        }
      }

      return arry.length > 1 ? arry : arry[0];
    },
    toggleAttr: function(nameAttr, active, disable) {
        var elem = this.get();
        active = active || "";
        disable = disable || "";
        
        const getAttr = elem.getAttribute(nameAttr)

        if(getAttr === active) elem.setAttribute(nameAttr, disable)
        else elem.setAttribute(nameAttr, active)
        
        return this
    }
  });

  global.extend(
    global,
    {
      ready: function (callback) {
        window.addEventListener("load", callback());
      },
      each: function (item, callback) {
        var i = 0,
          length = item.length;
        var typeItem = toString.call(item);
        if (
          typeItem == "[object NodeList]" ||
          typeItem == "[object HTMLCollection]"
        ) {
          item = slice(item);
        }

        if (!isArray(item)) throw Error("Isn't Array");

        for (; i < length; ) {
          var value = item[i];
          callback.call(value, value, i, item);
          i++;
        }
      },
      stringfy: function (object) {
        return JSON.stringify(object);
      },
      parse: function (stringJSON) {
        try {
          return JSON.parse(stringJSON);
        } catch (err) {
          return stringJSON;
        }
      },
      scroll: function (elem, callback) {
        elem.onscroll = function () {
          var scrollY = elem.scrollTop || elem.scrollY,
            scrollX = elem.scrollLeft || elem.scrollX;
          callback.call(
            {
              x: scrollX,
              y: scrollY,
            },
            scrollY,
            scrollX
          );
        };
      },
      form: function (id) {
        var elem = doc.getElementById(id);
        if (!elem) return new Error("ID don't exist");
        var newForm = {};
        var inputs = slice(elem.querySelectorAll("*[name]"));
        for (var i = 0; i < inputs.length; i++) {
          var item = inputs[i];
          var isInput = item.tagName == "INPUT";
          newForm[item.getAttribute("name")] = isInput
            ? item.value
            : item.dataset.value;
        }
        return JSON.stringify(newForm);
      },
      query: function (name) {
        if (typeof name === "string") {
          return doc.querySelector(name);
        }
      },
      /**
       * @param {String} url
       * @param {Object<{method,ready,send}>} config
       */
      ajax: function (url, config) {
        var { method, ready, send, contentType = "application/x-www-form-urlencoded" } = config;
        var xhr = new XMLHttpRequest({
          "Cache-Control": "no-cache, no-store, must-revalidate",
          Pragma: "no-cache",
          Expires: "0",
        });

        xhr.open(method, url);
        xhr.onload = function (e) {
          if (xhr.readyState === XMLHttpRequest.DONE) {
            if (xhr.status === 200) {
              ready.call(this, this, e);
            } else {
              console.log({ status: xhr.status });
            }
          } else {
            console.log({ readyState: xhr.readyState });
          }
        };
        xhr.setRequestHeader("Content-Type", contentType);
        xhr.send(send);
      },
      href: function (url, target) {
        var elem = doc.createElement("a");
        elem.href = url;

        if (!target) {
          elem.click();
        } else {
          elem.target = "_blank";
          elem.click();
        }
      },
      local: (function () {
        var local = win.localStorage
          ? (function (local) {
              return {
                set: function (name, value) {
                  local.setItem(name, value);
                  return local;
                },
                get: function (name) {
                  return local.getItem(name);
                },
                delete: function (name) {
                  local.removeItem(name);
                  return local;
                },
                key: function (index) {
                  return local.key(index);
                },
                clear: function () {
                  local.clear();
                  return local;
                },
              };
            })(win.localStorage)
          : (function () {
              throw new Error(
                "There is no compatibility for the LOCALSTORAGE property"
              );
            })();
        return local;
      })(),
      cokie: function (param) {
          doc["cookie"] = param;
      },
      getCokies: function (name) {
        var cokie = doc["cookie"];

        var cokies = cokie.split("; ");

        var newCokie = {};
        var array = [];

        for (var i = 0; i < cokies.length; i++) {
          var string = cokies[i];

          var bool = string.includes("=");
          if (bool) {
            var values = string.split("=");

            newCokie[values[0]] = values[1];
          } else {
            array.push(string);
            newCokie["values"] = array;
          }
        }
        return name ? newCokie[name] : newCokie;
      },
      parser: function (stringHTML, typeText) {
        if ("DOMParser" in window) {
          var parser = new DOMParser();
          typeText = typeText == undefined ? "text/html" : typeText;
          if (typeof stringHTML == "string") {
            var html = parser.parseFromString(stringHTML, typeText);
            if (html) {
              return global(html);
            }
          }
          throw new Error("Is not String");
        }

        var string = stringHTML;

        string = string.match(/(\<body[^>]*>([\W\w]*)<\/body\>)/)[0];

        var body = doc.createElement("body");
        body.innerHTML = string;

        if (body) {
          return global(body);
        }
      },
      scronim: (function () {
        function Animation() {}

        var _proto = Animation.prototype;
        /**
         *
         * @param {Element} items
         * @param {Object<{ move: Number, origin: String, delay: (Array || Number)}>, ready: function} settings
         * @returns
         */
        _proto.show = function show(items, settings) {
          if (!("IntersectionObserver" in window)) {
            return "Error";
          }

          var sty = function (elems, styles) {
            if (typeof styles == "string") {
              elems.style = styles;
              return;
            }
            for (var key in styles) {
              if (styles.hasOwnProperty(key)) {
                elems.style[key] = styles[key];
              }
            }
          };

          var elements = this.getElements(items);
          var styles = this.getStyles(settings);
          var delay = settings.delay;

          for (var i = 0; i < elements.length; i++) {
            var elem = elements[i];
            sty(elem, styles);
          }

          if (delay == null) delay = 0;
          var config = {
            root: null,
            rootMargin: "0px",
            threshold: 0.5,
          };

          var observer = new IntersectionObserver(function (entries) {
            for (var i = 0; i < entries.length; i++) {
              var entry = entries[i];
              var dely = delay[i] != null ? delay[i] : delay;

              if (entry.isIntersecting) {
                sty(entry.target, {
                  visibility: "visible",
                  opacity: 1,
                  transform: "translate(0,0)",
                  transition: dely + "s",
                });
                settings.ready.call(entry.target, entry.target)
              }

              if (i === entries.length - 1) break;
            }
          }, config);
          setTimeout(function () {
            for (var i = 0; i < elements.length; i++) {
              observer.observe(elements[i]);
            }
          }, 1000);
        };

        _proto.getStyles = function getStyles(settings) {
          var direction = this.getDirection(settings);
          var stringStyles = "visibility: visible; opacity: 0;".concat(
            direction
          );
          return stringStyles;
        };

        _proto.getElements = function getElements(items) {
          if (!Array.isArray(items) && typeof items === "string") {
            var getElement = function getElement(name) {
              return document.querySelector(name);
            };

            var elements = items.split(",");
            var arrayElements = elements.map(function (string) {
              return getElement(string);
            });
            return arrayElements;
          } else {
            return items;
          }
        };

        _proto.getDirection = function getDirection(_ref2) {
          var origin = _ref2.origin,
            move = _ref2.move;

          var create = function create(dir) {
            var one = dir[0] != null ? dir[0] : 0;
            var two = dir[1] != null ? dir[1] : 0;
            return "transform: translate(" + one + "px," + two + "px);";
          };

          var getOrigin = {
            top: create([null, "-" + move]),
            left: create(["-" + move]),
            right: create([move]),
            bottom: create([null, move]),
          };

          return (origin = getOrigin[origin]);
        };

        return Animation.prototype;
      })(),
    },
    1
  );

  global.url = function () {
    var loc = window.location;

    var protocol = loc.protocol,
      hostname = loc.hostname,
      pathname = loc.pathname,
      port = loc.port;

    var link = protocol + "//" + hostname + (port ? ":" + port : "");

    var URL_PROPERTY = {
      name: pathname,
      link: link + pathname,
      origin: link + "/",
      add: function (pathname) {
        return this.link + pathname;
      },
      replace: function (pathname) {
        return this.origin + pathname;
      },
    };

    return URL_PROPERTY;
  };

  // pollyfill de requestAnimationFrame
  !(function () {
    var lastTime = 0;
    var vendors = ['ms', 'moz', 'webkit', 'o'];
    
    for (var i = 0; i < vendors.length && !window.requestAnimationFrame; ++i) {
        window.requestAnimationFrame = window[vendors[i] + 'RequestAnimationFrame'];
        window.cancelAnimationFrame = window[vendors[i] + 'CancelAnimationFrame'] || window[vendors[i] + 'CancelRequestAnimationFrame'];
    }

    if (!window.requestAnimationFrame) {
        window.requestAnimationFrame = function (callback) {
            var currentTime = new Date().getTime();
            var timeToCall = Math.max(0, 16 - (currentTime - lastTime));
            var id = setTimeout(function () {
                callback(currentTime + timeToCall);
            }, timeToCall);
            lastTime = currentTime + timeToCall;
            return id;
        };
    }

    if (!window.cancelAnimationFrame) {
        window.cancelAnimationFrame = function (id) {
            clearTimeout(id);
        };
    }
  })()

  global.elem = function (name, config) {
    config = config == undefined ? {} : config;

    var addConfigElement = function (nameElem, cog) {
      var elem = doc.createElement(nameElem);
      for (var key in cog) {
        if (config.hasOwnProperty(key) && key != "children") {
          elem[key] = cog[key];
        }
      }
      return elem;
    };

    var elem = addConfigElement(name, config);

    if (config.children){
      for (var i = 0, children = config.children; i < children.length; i++) {
        var child = isObject(children[i]) ? children[i].get() : children[i]; 
        if(child) elem.appendChild(child);
        if(i === children.length - 1) break;
      }
    }

    if (elem) {
      return this(elem);
    }

  };

  if (window.$ === undefined) {
    window.$ = global;
  }

  !(function initDemoFloatingCard() {
    var STORAGE_KEY = "miproyectoseo_demo_card_minimized";

    function createCard() {
      if (!doc.body || doc.getElementById("demo-floating-card")) {
        return;
      }

      if (!doc.getElementById("demo-floating-card-styles")) {
        var style = doc.createElement("style");
        style.id = "demo-floating-card-styles";
        style.textContent =
          "#demo-floating-card,#demo-floating-card *{box-sizing:border-box;}" +
          "#demo-floating-card{position:fixed;right:24px;bottom:24px;z-index:450;max-width:340px;width:calc(100vw - 32px);padding:14px 16px;border-radius:12px;background:#161A22;border:1px solid #2A303E;box-shadow:0 10px 28px rgba(0,0,0,0.45);color:#F3F4F6;font-family:var(--font-roboto),system-ui,-apple-system,sans-serif;transition:transform 0.25s ease,opacity 0.25s ease,box-shadow 0.25s ease;}" +
          "#demo-floating-card.has-contact-fab{bottom:118px;}" +
          "#demo-floating-card.is-minimized{width:auto;max-width:calc(100vw - 32px);padding:9px 14px;border-radius:999px;cursor:pointer;}" +
          "#demo-floating-card.is-minimized:hover{transform:translateY(-2px);box-shadow:0 12px 30px rgba(0,0,0,0.55);border-color:#3B4254;}" +
          "#demo-floating-card .demo-card-header{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:8px;}" +
          "#demo-floating-card.is-minimized .demo-card-header{margin-bottom:0;}" +
          "#demo-floating-card .demo-card-badge{display:inline-flex;align-items:center;gap:7px;padding:3px 9px;border-radius:999px;background:rgba(212,154,66,0.14);border:1px solid rgba(212,154,66,0.35);color:#E5B769;font-family:var(--font-poppins),system-ui,-apple-system,sans-serif;font-size:11px;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;line-height:1.2;}" +
          "#demo-floating-card .demo-card-dot{width:6px;height:6px;border-radius:50%;background:#D49A42;flex-shrink:0;}" +
          "#demo-floating-card .demo-card-compact-text{display:none;font-size:12.5px;font-weight:500;color:#F3F4F6;line-height:1.3;white-space:nowrap;}" +
          "#demo-floating-card.is-minimized .demo-card-compact-text{display:inline;}" +
          "#demo-floating-card.is-minimized .demo-card-body{display:none;}" +
          "#demo-floating-card .demo-card-toggle{width:26px;height:26px;border-radius:8px;border:1px solid #2A303E;background:#1C212B;color:#D1D5DB;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;flex-shrink:0;padding:0;transition:background 0.2s ease,border-color 0.2s ease;}" +
          "#demo-floating-card .demo-card-toggle:hover{background:#252B38;border-color:#3B4254;color:#FFFFFF;}" +
          "#demo-floating-card .demo-card-title{margin:0 0 4px 0;font-family:var(--font-poppins),system-ui,-apple-system,sans-serif;font-size:14px;font-weight:700;color:#F3F4F6;line-height:1.35;}" +
          "#demo-floating-card .demo-card-text{margin:0;font-size:13px;font-weight:500;color:#9CA3AF;line-height:1.45;}" +
          "@media (max-width:540px){#demo-floating-card{right:14px;left:14px;bottom:14px;width:auto;max-width:none;}#demo-floating-card.has-contact-fab{bottom:118px;}#demo-floating-card.is-minimized{left:auto;right:14px;width:auto;max-width:calc(100vw - 28px);}#demo-floating-card .demo-card-compact-text{white-space:normal;}}";
        (doc.head || doc.documentElement).appendChild(style);
      }

      var card = doc.createElement("aside");
      card.id = "demo-floating-card";
      card.setAttribute("role", "note");
      card.setAttribute("aria-label", "Aviso de entorno de demostración");

      if (doc.querySelector(".contact-fab")) {
        card.className = "has-contact-fab";
      }

      var isMinimized = false;
      try {
        isMinimized = win.sessionStorage && win.sessionStorage.getItem(STORAGE_KEY) === "1";
      } catch (e) {}

      card.innerHTML =
        '<div class="demo-card-header">' +
          '<span class="demo-card-badge"><span class="demo-card-dot" aria-hidden="true"></span>DEMO</span>' +
          '<span class="demo-card-compact-text">Vista demo · No ingresar datos reales</span>' +
          '<button type="button" class="demo-card-toggle" aria-label="Minimizar aviso de demo" title="Minimizar">' +
            '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">' +
              '<path class="demo-toggle-path" d="M6 15L12 9L18 15" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>' +
            '</svg>' +
          '</button>' +
        '</div>' +
        '<div class="demo-card-body">' +
          '<p class="demo-card-title">Estás viendo una demo</p>' +
          '<p class="demo-card-text">Esta aplicación es solo una demostración. No ingreses datos reales (personales, contraseñas ni información bancaria).</p>' +
        '</div>';

      var toggleBtn = card.querySelector(".demo-card-toggle");
      var togglePath = card.querySelector(".demo-toggle-path");

      function applyState(minimized) {
        if (minimized) {
          card.classList.add("is-minimized");
          toggleBtn.setAttribute("aria-expanded", "false");
          toggleBtn.setAttribute("aria-label", "Expandir aviso de demo");
          toggleBtn.setAttribute("title", "Expandir");
          togglePath.setAttribute("d", "M6 15L12 9L18 15");
        } else {
          card.classList.remove("is-minimized");
          toggleBtn.setAttribute("aria-expanded", "true");
          toggleBtn.setAttribute("aria-label", "Minimizar aviso de demo");
          toggleBtn.setAttribute("title", "Minimizar");
          togglePath.setAttribute("d", "M6 9L12 15L18 9");
        }
        try {
          if (win.sessionStorage) {
            win.sessionStorage.setItem(STORAGE_KEY, minimized ? "1" : "0");
          }
        } catch (e) {}
      }

      applyState(isMinimized);

      toggleBtn.addEventListener("click", function (e) {
        e.stopPropagation();
        applyState(!card.classList.contains("is-minimized"));
      });

      card.addEventListener("click", function () {
        if (card.classList.contains("is-minimized")) {
          applyState(false);
        }
      });

      doc.body.appendChild(card);
    }

    if (doc.readyState === "loading") {
      doc.addEventListener("DOMContentLoaded", createCard);
    } else {
      createCard();
    }
  })();

  !(function () {
    function initBoxTools() {
      var boxes = doc.querySelectorAll(".box-tool");
      if (!boxes.length) return;

      var observer = "IntersectionObserver" in win
        ? new IntersectionObserver(function (entries) {
            for (var i = 0; i < entries.length; i++) {
              if (!entries[i].isIntersecting) continue;
              (function (target) {
                target.classList.add("is-visible");
                observer.unobserve(target);
                setTimeout(function () {
                  target.classList.remove("box-tool--animate", "is-visible");
                }, 760);
              })(entries[i].target);
            }
          }, { threshold: 0.14 })
        : null;

      for (var i = 0; i < boxes.length; i++) {
        (function (box) {
          if (observer) {
            box.classList.add("box-tool--animate");
            observer.observe(box);
          }

          box.addEventListener("mousemove", function (e) {
            var rect = box.getBoundingClientRect();
            box.style.setProperty("--bx", (e.clientX - rect.left).toFixed(1) + "px");
            box.style.setProperty("--by", (e.clientY - rect.top).toFixed(1) + "px");
          }, { passive: true });
        })(boxes[i]);
      }
    }

    if (doc.readyState === "loading") {
      doc.addEventListener("DOMContentLoaded", initBoxTools);
    } else {
      initBoxTools();
    }
  })();
})(typeof window != "undefined" ? window : this);
