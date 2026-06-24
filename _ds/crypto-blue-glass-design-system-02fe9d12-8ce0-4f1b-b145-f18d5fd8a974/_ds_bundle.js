/* @ds-bundle: {"format":3,"namespace":"CryptoBlueGlassDesignSystem_02fe9d","components":[{"name":"Button","sourcePath":"components/core/Button.jsx"},{"name":"Card","sourcePath":"components/core/Card.jsx"},{"name":"Chip","sourcePath":"components/core/Chip.jsx"},{"name":"AssetRow","sourcePath":"components/data/AssetRow.jsx"},{"name":"CoinIcon","sourcePath":"components/data/CoinIcon.jsx"},{"name":"Tooltip","sourcePath":"components/feedback/Tooltip.jsx"},{"name":"Checkbox","sourcePath":"components/forms/Checkbox.jsx"},{"name":"Input","sourcePath":"components/forms/Input.jsx"},{"name":"SearchField","sourcePath":"components/navigation/SearchField.jsx"},{"name":"TopNav","sourcePath":"components/navigation/TopNav.jsx"}],"sourceHashes":{"components/core/Button.jsx":"dc50ebc3af36","components/core/Card.jsx":"2e10f8ac7531","components/core/Chip.jsx":"94be67f9b9a2","components/data/AssetRow.jsx":"85e18638b676","components/data/CoinIcon.jsx":"42edfaeadb8c","components/feedback/Tooltip.jsx":"b7f85da97e7f","components/forms/Checkbox.jsx":"345d630e46ed","components/forms/Input.jsx":"a2dd3fcef54e","components/navigation/SearchField.jsx":"81d31592d3c8","components/navigation/TopNav.jsx":"106a5c8855c8","ui_kits/exchange/AssetDetailScreen.jsx":"83efe9cb48b3","ui_kits/exchange/PortfolioScreen.jsx":"4ba163534e54","ui_kits/exchange/TradeModal.jsx":"351c8fb1f57f"},"inlinedExternals":[],"unexposedExports":[]} */

(() => {

const __ds_ns = (window.CryptoBlueGlassDesignSystem_02fe9d = window.CryptoBlueGlassDesignSystem_02fe9d || {});

const __ds_scope = {};

(__ds_ns.__errors = __ds_ns.__errors || []);

// components/core/Button.jsx
try { (() => {
function _extends() { return _extends = Object.assign ? Object.assign.bind() : function (n) { for (var e = 1; e < arguments.length; e++) { var t = arguments[e]; for (var r in t) ({}).hasOwnProperty.call(t, r) && (n[r] = t[r]); } return n; }, _extends.apply(null, arguments); }
/**
 * Button — primary interactive control for Crypto Blue Glass.
 * Variants: primary (Coinbase Blue), secondary (glass), ghost. Sizes: md (44px), sm (36px).
 */
function Button({
  variant = 'primary',
  size = 'md',
  disabled = false,
  fullWidth = false,
  leftIcon = null,
  rightIcon = null,
  children,
  style = {},
  ...rest
}) {
  const heights = {
    md: 44,
    sm: 36
  };
  const pads = {
    md: '0 20px',
    sm: '0 14px'
  };
  const fontSizes = {
    md: 15,
    sm: 14
  };
  const base = {
    display: 'inline-flex',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
    height: heights[size],
    minWidth: 100,
    padding: pads[size],
    borderRadius: 'var(--radius-md)',
    fontFamily: 'var(--font-display)',
    fontWeight: 700,
    fontSize: fontSizes[size],
    lineHeight: 1,
    cursor: disabled ? 'not-allowed' : 'pointer',
    opacity: disabled ? 0.4 : 1,
    width: fullWidth ? '100%' : undefined,
    transition: 'background 140ms ease, border-color 140ms ease, transform 90ms ease, box-shadow 140ms ease',
    whiteSpace: 'nowrap',
    userSelect: 'none'
  };
  const variants = {
    primary: {
      background: 'var(--color-primary)',
      color: '#fff',
      border: '1px solid transparent',
      boxShadow: 'var(--elev-1)'
    },
    secondary: {
      background: 'var(--color-surface)',
      color: 'var(--color-text-primary)',
      border: '1px solid var(--color-border)',
      backdropFilter: 'blur(var(--blur-input))',
      WebkitBackdropFilter: 'blur(var(--blur-input))',
      boxShadow: 'var(--elev-1)'
    },
    ghost: {
      background: 'transparent',
      color: 'var(--color-primary)',
      border: '1px solid transparent'
    }
  };
  const hoverFor = (e, on) => {
    if (disabled) return;
    const el = e.currentTarget;
    if (variant === 'primary') el.style.background = on ? 'var(--color-primary-hover)' : 'var(--color-primary)';
    if (variant === 'secondary') {
      el.style.background = on ? 'var(--glass-surface-hover)' : 'var(--color-surface)';
      el.style.borderColor = on ? 'var(--color-primary-border-strong)' : 'var(--color-border)';
    }
    if (variant === 'ghost') el.style.background = on ? 'var(--color-primary-ring)' : 'transparent';
  };
  return /*#__PURE__*/React.createElement("button", _extends({
    type: "button",
    disabled: disabled,
    style: {
      ...base,
      ...variants[variant],
      ...style
    },
    onMouseEnter: e => hoverFor(e, true),
    onMouseLeave: e => {
      hoverFor(e, false);
      e.currentTarget.style.transform = 'none';
    },
    onMouseDown: e => {
      if (!disabled) e.currentTarget.style.transform = 'scale(0.97)';
    },
    onMouseUp: e => {
      if (!disabled) e.currentTarget.style.transform = 'none';
    }
  }, rest), leftIcon, children, rightIcon);
}
Object.assign(__ds_scope, { Button });
})(); } catch (e) { __ds_ns.__errors.push({ path: "components/core/Button.jsx", error: String((e && e.message) || e) }); }

// components/core/Card.jsx
try { (() => {
function _extends() { return _extends = Object.assign ? Object.assign.bind() : function (n) { for (var e = 1; e < arguments.length; e++) { var t = arguments[e]; for (var r in t) ({}).hasOwnProperty.call(t, r) && (n[r] = t[r]); } return n; }, _extends.apply(null, arguments); }
/**
 * Card — glass surface panel. Optional hover lift for interactive/asset cards.
 */
function Card({
  interactive = false,
  padding = 20,
  children,
  style = {},
  ...rest
}) {
  const [hover, setHover] = React.useState(false);
  const s = {
    background: interactive && hover ? 'var(--glass-surface-hover)' : 'var(--color-surface)',
    border: `1px solid ${interactive && hover ? 'var(--color-primary-border-strong)' : 'var(--color-border)'}`,
    borderRadius: 'var(--radius-lg)',
    padding,
    backdropFilter: 'blur(var(--blur-card))',
    WebkitBackdropFilter: 'blur(var(--blur-card))',
    boxShadow: interactive && hover ? 'var(--elev-2)' : 'var(--elev-1)',
    transition: 'background 160ms ease, border-color 160ms ease, box-shadow 160ms ease',
    ...style
  };
  return /*#__PURE__*/React.createElement("div", _extends({
    style: s,
    onMouseEnter: () => interactive && setHover(true),
    onMouseLeave: () => interactive && setHover(false)
  }, rest), children);
}
Object.assign(__ds_scope, { Card });
})(); } catch (e) { __ds_ns.__errors.push({ path: "components/core/Card.jsx", error: String((e && e.message) || e) }); }

// components/core/Chip.jsx
try { (() => {
/**
 * Chip — pill for 24h change / status. tone: positive | negative | neutral.
 * Pass value to auto-prefix with ▲ / ▼.
 */
function Chip({
  tone = 'neutral',
  children,
  showArrow = false,
  style = {}
}) {
  const tones = {
    positive: {
      bg: 'var(--color-success-tint)',
      fg: 'var(--color-success)',
      arrow: '▲'
    },
    negative: {
      bg: 'var(--color-error-tint)',
      fg: 'var(--color-error)',
      arrow: '▼'
    },
    neutral: {
      bg: 'var(--color-neutral-tint)',
      fg: 'var(--color-secondary)',
      arrow: ''
    }
  };
  const t = tones[tone];
  return /*#__PURE__*/React.createElement("span", {
    style: {
      display: 'inline-flex',
      alignItems: 'center',
      gap: 4,
      height: 28,
      padding: '0 10px',
      borderRadius: 'var(--radius-pill)',
      background: t.bg,
      color: t.fg,
      fontFamily: 'var(--font-mono)',
      fontVariantNumeric: 'tabular-nums',
      fontSize: 13,
      fontWeight: 500,
      ...style
    }
  }, showArrow && t.arrow && /*#__PURE__*/React.createElement("span", {
    style: {
      fontSize: 9
    }
  }, t.arrow), children);
}
Object.assign(__ds_scope, { Chip });
})(); } catch (e) { __ds_ns.__errors.push({ path: "components/core/Chip.jsx", error: String((e && e.message) || e) }); }

// components/data/CoinIcon.jsx
try { (() => {
const COINS = {
  BTC: {
    color: '#F7931A',
    glyph: '₿'
  },
  ETH: {
    color: '#627EEA',
    glyph: 'Ξ'
  },
  SOL: {
    color: '#9945FF',
    glyph: '◎'
  },
  USDC: {
    color: '#2775CA',
    glyph: '$'
  },
  XRP: {
    color: '#23292F',
    glyph: '✕'
  },
  ADA: {
    color: '#0033AD',
    glyph: '₳'
  },
  DOGE: {
    color: '#C2A633',
    glyph: 'Ð'
  },
  AVAX: {
    color: '#E84142',
    glyph: '▲'
  },
  LINK: {
    color: '#2A5ADA',
    glyph: '⬡'
  },
  MATIC: {
    color: '#8247E5',
    glyph: '⬢'
  }
};

/**
 * CoinIcon — circular asset token. Pass a known ticker for brand color + glyph,
 * or override color/glyph. Falls back to the ticker's first letter.
 */
function CoinIcon({
  ticker = 'BTC',
  size = 32,
  color,
  glyph,
  style = {}
}) {
  const c = COINS[ticker] || {};
  const bg = color || c.color || 'var(--color-primary)';
  const g = glyph || c.glyph || (ticker ? ticker[0] : '•');
  return /*#__PURE__*/React.createElement("span", {
    style: {
      width: size,
      height: size,
      flex: 'none',
      borderRadius: 'var(--radius-pill)',
      background: bg,
      color: '#fff',
      display: 'inline-flex',
      alignItems: 'center',
      justifyContent: 'center',
      fontFamily: 'var(--font-display)',
      fontWeight: 700,
      fontSize: size * 0.5,
      boxShadow: 'inset 0 1px 0 rgba(255,255,255,0.35), 0 1px 2px rgba(5,15,26,0.18)',
      ...style
    }
  }, g);
}
Object.assign(__ds_scope, { CoinIcon });
})(); } catch (e) { __ds_ns.__errors.push({ path: "components/data/CoinIcon.jsx", error: String((e && e.message) || e) }); }

// components/data/AssetRow.jsx
try { (() => {
/**
 * AssetRow — 64px list row: icon + name/ticker left, price + 24h change right.
 * change is a number (percent); sign drives chip tone & arrow.
 */
function AssetRow({
  ticker = 'BTC',
  name = 'Bitcoin',
  price = '$0.00',
  change = 0,
  sparkline = null,
  onClick
}) {
  const [hover, setHover] = React.useState(false);
  const tone = change > 0 ? 'positive' : change < 0 ? 'negative' : 'neutral';
  const changeStr = `${change > 0 ? '+' : ''}${change.toFixed(2)}%`;
  return /*#__PURE__*/React.createElement("div", {
    onClick: onClick,
    onMouseEnter: () => setHover(true),
    onMouseLeave: () => setHover(false),
    style: {
      display: 'flex',
      alignItems: 'center',
      gap: 14,
      height: 64,
      padding: '0 16px',
      borderRadius: 'var(--radius-md)',
      background: hover ? 'var(--glass-row-hover)' : 'transparent',
      cursor: onClick ? 'pointer' : 'default',
      transition: 'background 120ms ease'
    }
  }, /*#__PURE__*/React.createElement(__ds_scope.CoinIcon, {
    ticker: ticker,
    size: 36
  }), /*#__PURE__*/React.createElement("div", {
    style: {
      display: 'flex',
      flexDirection: 'column',
      gap: 2,
      minWidth: 0
    }
  }, /*#__PURE__*/React.createElement("span", {
    style: {
      fontWeight: 700,
      fontSize: 15,
      color: 'var(--color-text-primary)'
    }
  }, name), /*#__PURE__*/React.createElement("span", {
    className: "mono",
    style: {
      fontSize: 13,
      color: 'var(--color-text-secondary)'
    }
  }, ticker)), sparkline && /*#__PURE__*/React.createElement("div", {
    style: {
      marginLeft: 'auto',
      marginRight: 4
    }
  }, sparkline), /*#__PURE__*/React.createElement("div", {
    style: {
      marginLeft: sparkline ? 0 : 'auto',
      display: 'flex',
      flexDirection: 'column',
      alignItems: 'flex-end',
      gap: 4
    }
  }, /*#__PURE__*/React.createElement("span", {
    className: "mono",
    style: {
      fontSize: 15,
      fontWeight: 500,
      color: 'var(--color-text-primary)'
    }
  }, price), /*#__PURE__*/React.createElement(__ds_scope.Chip, {
    tone: tone,
    showArrow: true
  }, changeStr.replace('-', '').replace('+', ''))));
}
Object.assign(__ds_scope, { AssetRow });
})(); } catch (e) { __ds_ns.__errors.push({ path: "components/data/AssetRow.jsx", error: String((e && e.message) || e) }); }

// components/feedback/Tooltip.jsx
try { (() => {
/**
 * Tooltip — dark glass label on hover. position: top | bottom.
 */
function Tooltip({
  label,
  position = 'top',
  children
}) {
  const [show, setShow] = React.useState(false);
  const pos = position === 'bottom' ? {
    top: '100%',
    marginTop: 8
  } : {
    bottom: '100%',
    marginBottom: 8
  };
  return /*#__PURE__*/React.createElement("span", {
    style: {
      position: 'relative',
      display: 'inline-flex'
    },
    onMouseEnter: () => setShow(true),
    onMouseLeave: () => setShow(false)
  }, children, show && /*#__PURE__*/React.createElement("span", {
    style: {
      position: 'absolute',
      left: '50%',
      transform: 'translateX(-50%)',
      ...pos,
      background: 'rgba(5,15,26,0.90)',
      backdropFilter: 'blur(12px)',
      WebkitBackdropFilter: 'blur(12px)',
      color: '#fff',
      fontSize: 13,
      fontWeight: 500,
      lineHeight: 1.4,
      padding: '8px 12px',
      borderRadius: 8,
      whiteSpace: 'nowrap',
      boxShadow: 'var(--elev-2)',
      zIndex: 50,
      pointerEvents: 'none'
    }
  }, label));
}
Object.assign(__ds_scope, { Tooltip });
})(); } catch (e) { __ds_ns.__errors.push({ path: "components/feedback/Tooltip.jsx", error: String((e && e.message) || e) }); }

// components/forms/Checkbox.jsx
try { (() => {
/**
 * Checkbox — 18px glass square, blue when checked.
 */
function Checkbox({
  checked = false,
  onChange,
  disabled = false,
  label = null,
  style = {}
}) {
  const [focus, setFocus] = React.useState(false);
  const box = {
    width: 18,
    height: 18,
    flex: 'none',
    borderRadius: 6,
    border: checked ? '1.5px solid var(--color-primary)' : '1.5px solid var(--color-border)',
    background: checked ? 'var(--color-primary)' : 'var(--glass-input)',
    display: 'flex',
    alignItems: 'center',
    justifyContent: 'center',
    transition: 'background 120ms ease, border-color 120ms ease',
    boxShadow: focus ? '0 0 0 2px var(--color-surface-solid), 0 0 0 4px rgba(0,82,255,0.25)' : 'none'
  };
  return /*#__PURE__*/React.createElement("label", {
    style: {
      display: 'inline-flex',
      alignItems: 'center',
      gap: 10,
      cursor: disabled ? 'not-allowed' : 'pointer',
      opacity: disabled ? 0.4 : 1,
      ...style
    }
  }, /*#__PURE__*/React.createElement("input", {
    type: "checkbox",
    checked: checked,
    disabled: disabled,
    onChange: onChange,
    onFocus: () => setFocus(true),
    onBlur: () => setFocus(false),
    style: {
      position: 'absolute',
      opacity: 0,
      width: 0,
      height: 0
    }
  }), /*#__PURE__*/React.createElement("span", {
    style: box
  }, checked && /*#__PURE__*/React.createElement("svg", {
    width: "11",
    height: "11",
    viewBox: "0 0 12 12",
    fill: "none"
  }, /*#__PURE__*/React.createElement("path", {
    d: "M2.5 6.2L4.8 8.5L9.5 3.5",
    stroke: "#fff",
    strokeWidth: "1.8",
    strokeLinecap: "round",
    strokeLinejoin: "round"
  }))), label && /*#__PURE__*/React.createElement("span", {
    style: {
      fontSize: 14,
      color: 'var(--color-text-primary)'
    }
  }, label));
}
Object.assign(__ds_scope, { Checkbox });
})(); } catch (e) { __ds_ns.__errors.push({ path: "components/forms/Checkbox.jsx", error: String((e && e.message) || e) }); }

// components/forms/Input.jsx
try { (() => {
function _extends() { return _extends = Object.assign ? Object.assign.bind() : function (n) { for (var e = 1; e < arguments.length; e++) { var t = arguments[e]; for (var r in t) ({}).hasOwnProperty.call(t, r) && (n[r] = t[r]); } return n; }, _extends.apply(null, arguments); }
/**
 * Input — glass text field. 44px tall, blur, blue focus ring.
 * Pass mono for crypto amount fields (JetBrains Mono, tabular).
 */
function Input({
  mono = false,
  error = false,
  leftIcon = null,
  rightAddon = null,
  style = {},
  ...rest
}) {
  const [focused, setFocused] = React.useState(false);
  const wrap = {
    display: 'flex',
    alignItems: 'center',
    gap: 8,
    height: 44,
    padding: '0 14px',
    borderRadius: 'var(--radius-md)',
    background: 'var(--glass-input)',
    backdropFilter: 'blur(var(--blur-input))',
    WebkitBackdropFilter: 'blur(var(--blur-input))',
    border: error ? '1px solid var(--color-error)' : focused ? '2px solid var(--color-primary)' : '1px solid var(--color-border)',
    boxShadow: focused && !error ? '0 0 0 4px var(--color-primary-ring)' : 'none',
    transition: 'border-color 120ms ease, box-shadow 120ms ease',
    // keep height stable when border grows to 2px on focus
    paddingLeft: focused && !error ? 13 : 14,
    paddingRight: focused && !error ? 13 : 14
  };
  const field = {
    flex: 1,
    minWidth: 0,
    border: 'none',
    outline: 'none',
    background: 'transparent',
    fontFamily: mono ? 'var(--font-mono)' : 'var(--font-body)',
    fontVariantNumeric: mono ? 'tabular-nums' : 'normal',
    fontSize: mono ? 16 : 15,
    fontWeight: mono ? 500 : 400,
    color: 'var(--color-text-primary)',
    ...style
  };
  return /*#__PURE__*/React.createElement("div", {
    style: wrap
  }, leftIcon && /*#__PURE__*/React.createElement("span", {
    style: {
      display: 'flex',
      color: 'var(--color-neutral)'
    }
  }, leftIcon), /*#__PURE__*/React.createElement("input", _extends({
    style: field,
    onFocus: e => {
      setFocused(true);
      rest.onFocus && rest.onFocus(e);
    },
    onBlur: e => {
      setFocused(false);
      rest.onBlur && rest.onBlur(e);
    }
  }, rest)), rightAddon && /*#__PURE__*/React.createElement("span", {
    style: {
      display: 'flex',
      color: 'var(--color-text-secondary)',
      fontWeight: 500,
      fontSize: 14
    }
  }, rightAddon));
}
Object.assign(__ds_scope, { Input });
})(); } catch (e) { __ds_ns.__errors.push({ path: "components/forms/Input.jsx", error: String((e && e.message) || e) }); }

// components/navigation/SearchField.jsx
try { (() => {
function _extends() { return _extends = Object.assign ? Object.assign.bind() : function (n) { for (var e = 1; e < arguments.length; e++) { var t = arguments[e]; for (var r in t) ({}).hasOwnProperty.call(t, r) && (n[r] = t[r]); } return n; }, _extends.apply(null, arguments); }
/**
 * SearchField — glass search input with magnifier. Stronger glass + blue border on focus.
 */
function SearchField({
  placeholder = 'Search assets',
  value,
  onChange,
  style = {},
  ...rest
}) {
  const [focus, setFocus] = React.useState(false);
  return /*#__PURE__*/React.createElement("div", {
    style: {
      display: 'flex',
      alignItems: 'center',
      gap: 10,
      height: 44,
      padding: '0 14px',
      borderRadius: 'var(--radius-md)',
      background: focus ? 'var(--glass-surface-hover)' : 'var(--glass-input)',
      backdropFilter: 'blur(var(--blur-input))',
      WebkitBackdropFilter: 'blur(var(--blur-input))',
      border: focus ? '2px solid var(--color-primary)' : '1px solid var(--color-border)',
      boxShadow: focus ? '0 0 0 4px var(--color-primary-ring)' : 'none',
      transition: 'background 120ms ease, border-color 120ms ease, box-shadow 120ms ease',
      ...style
    }
  }, /*#__PURE__*/React.createElement("svg", {
    width: "16",
    height: "16",
    viewBox: "0 0 16 16",
    fill: "none",
    style: {
      flex: 'none',
      color: 'var(--color-neutral)'
    }
  }, /*#__PURE__*/React.createElement("circle", {
    cx: "7",
    cy: "7",
    r: "5",
    stroke: "currentColor",
    strokeWidth: "1.6"
  }), /*#__PURE__*/React.createElement("path", {
    d: "M11 11l3.5 3.5",
    stroke: "currentColor",
    strokeWidth: "1.6",
    strokeLinecap: "round"
  })), /*#__PURE__*/React.createElement("input", _extends({
    value: value,
    onChange: onChange,
    placeholder: placeholder,
    onFocus: () => setFocus(true),
    onBlur: () => setFocus(false),
    style: {
      flex: 1,
      minWidth: 0,
      border: 'none',
      outline: 'none',
      background: 'transparent',
      fontFamily: 'var(--font-body)',
      fontSize: 15,
      color: 'var(--color-text-primary)'
    }
  }, rest)));
}
Object.assign(__ds_scope, { SearchField });
})(); } catch (e) { __ds_ns.__errors.push({ path: "components/navigation/SearchField.jsx", error: String((e && e.message) || e) }); }

// components/navigation/TopNav.jsx
try { (() => {
/**
 * TopNav — 64px glass top bar. Logo left, centered links, CTA right.
 * items: [{label, active}]. logoSrc points at the brandmark.
 */
function TopNav({
  items = [],
  logoSrc = 'assets/logo-wordmark.svg',
  onTrade,
  right = null
}) {
  return /*#__PURE__*/React.createElement("nav", {
    style: {
      display: 'flex',
      alignItems: 'center',
      height: 64,
      padding: '0 24px',
      background: 'var(--color-surface)',
      backdropFilter: 'blur(var(--blur-nav))',
      WebkitBackdropFilter: 'blur(var(--blur-nav))',
      borderBottom: '1px solid var(--color-border)'
    }
  }, /*#__PURE__*/React.createElement("img", {
    src: logoSrc,
    alt: "BlueGlass",
    style: {
      height: 28,
      display: 'block'
    }
  }), /*#__PURE__*/React.createElement("div", {
    style: {
      display: 'flex',
      alignItems: 'center',
      gap: 28,
      margin: '0 auto'
    }
  }, items.map(it => /*#__PURE__*/React.createElement("a", {
    key: it.label,
    href: "#",
    onClick: e => e.preventDefault(),
    style: {
      position: 'relative',
      fontFamily: 'var(--font-body)',
      fontWeight: 500,
      fontSize: 15,
      textDecoration: 'none',
      color: it.active ? 'var(--color-primary)' : 'var(--color-text-secondary)',
      paddingBottom: 2
    }
  }, it.label, it.active && /*#__PURE__*/React.createElement("span", {
    style: {
      position: 'absolute',
      left: 0,
      right: 0,
      bottom: -20,
      height: 2,
      background: 'var(--color-primary)',
      boxShadow: '0 0 8px rgba(0,82,255,0.6)'
    }
  })))), /*#__PURE__*/React.createElement("div", {
    style: {
      display: 'flex',
      alignItems: 'center',
      gap: 12
    }
  }, right, /*#__PURE__*/React.createElement(__ds_scope.Button, {
    size: "sm",
    onClick: onTrade
  }, "Trade")));
}
Object.assign(__ds_scope, { TopNav });
})(); } catch (e) { __ds_ns.__errors.push({ path: "components/navigation/TopNav.jsx", error: String((e && e.message) || e) }); }

// ui_kits/exchange/AssetDetailScreen.jsx
try { (() => {
const {
  Card,
  Button,
  Input,
  Chip,
  CoinIcon
} = window.CryptoBlueGlassDesignSystem_02fe9d;
const INFO = {
  BTC: {
    name: 'Bitcoin',
    price: 64210.50,
    change: 2.41,
    mcap: '$1.26T',
    vol: '$38.4B',
    supply: '19.7M BTC'
  },
  ETH: {
    name: 'Ethereum',
    price: 3180.22,
    change: -1.08,
    mcap: '$382.1B',
    vol: '$14.2B',
    supply: '120.2M ETH'
  },
  SOL: {
    name: 'Solana',
    price: 147.90,
    change: 5.67,
    mcap: '$67.8B',
    vol: '$3.1B',
    supply: '458.3M SOL'
  }
};
function PriceChart({
  up
}) {
  const path = up ? 'M0,150 C60,140 90,90 150,100 C210,110 260,60 320,70 C380,80 440,30 520,20' : 'M0,30 C60,40 90,90 150,80 C210,70 260,120 320,110 C380,100 440,150 520,160';
  const color = up ? 'var(--color-success)' : 'var(--color-error)';
  return /*#__PURE__*/React.createElement("svg", {
    width: "100%",
    height: "200",
    viewBox: "0 0 520 200",
    preserveAspectRatio: "none",
    style: {
      display: 'block'
    }
  }, /*#__PURE__*/React.createElement("defs", null, /*#__PURE__*/React.createElement("linearGradient", {
    id: "fill",
    x1: "0",
    y1: "0",
    x2: "0",
    y2: "1"
  }, /*#__PURE__*/React.createElement("stop", {
    offset: "0%",
    stopColor: color,
    stopOpacity: "0.18"
  }), /*#__PURE__*/React.createElement("stop", {
    offset: "100%",
    stopColor: color,
    stopOpacity: "0"
  }))), /*#__PURE__*/React.createElement("path", {
    d: path + ' L520,200 L0,200 Z',
    fill: "url(#fill)"
  }), /*#__PURE__*/React.createElement("path", {
    d: path,
    fill: "none",
    stroke: color,
    strokeWidth: "2.5",
    strokeLinecap: "round"
  }));
}
function AssetDetailScreen({
  ticker = 'BTC',
  onBack,
  onTrade
}) {
  const a = INFO[ticker] || INFO.BTC;
  const up = a.change >= 0;
  const [amount, setAmount] = React.useState('');
  const ranges = ['1H', '1D', '1W', '1M', '1Y', 'All'];
  const [range, setRange] = React.useState('1D');
  return /*#__PURE__*/React.createElement("div", {
    style: {
      maxWidth: 1100,
      margin: '0 auto',
      padding: '24px 24px 64px'
    }
  }, /*#__PURE__*/React.createElement(Button, {
    variant: "ghost",
    size: "sm",
    onClick: onBack,
    style: {
      minWidth: 0,
      padding: '0 8px',
      marginBottom: 16
    }
  }, "\u2190 Markets"), /*#__PURE__*/React.createElement("div", {
    style: {
      display: 'flex',
      gap: 16,
      flexWrap: 'wrap'
    }
  }, /*#__PURE__*/React.createElement("div", {
    style: {
      flex: '2 1 520px'
    }
  }, /*#__PURE__*/React.createElement("div", {
    style: {
      display: 'flex',
      alignItems: 'center',
      gap: 14,
      marginBottom: 18
    }
  }, /*#__PURE__*/React.createElement(CoinIcon, {
    ticker: ticker,
    size: 48
  }), /*#__PURE__*/React.createElement("div", null, /*#__PURE__*/React.createElement("h1", {
    style: {
      fontSize: 28
    }
  }, a.name, " ", /*#__PURE__*/React.createElement("span", {
    className: "mono",
    style: {
      fontSize: 18,
      fontWeight: 500,
      color: 'var(--color-text-secondary)'
    }
  }, ticker))), /*#__PURE__*/React.createElement("div", {
    style: {
      marginLeft: 'auto',
      textAlign: 'right'
    }
  }, /*#__PURE__*/React.createElement("div", {
    className: "mono",
    style: {
      fontSize: 28,
      fontWeight: 500
    }
  }, "$", a.price.toLocaleString('en-US', {
    minimumFractionDigits: 2
  })), /*#__PURE__*/React.createElement("div", {
    style: {
      display: 'flex',
      justifyContent: 'flex-end',
      marginTop: 4
    }
  }, /*#__PURE__*/React.createElement(Chip, {
    tone: up ? 'positive' : 'negative',
    showArrow: true
  }, Math.abs(a.change).toFixed(2), "%")))), /*#__PURE__*/React.createElement(Card, {
    padding: 20
  }, /*#__PURE__*/React.createElement(PriceChart, {
    up: up
  }), /*#__PURE__*/React.createElement("div", {
    style: {
      display: 'flex',
      gap: 6,
      marginTop: 16
    }
  }, ranges.map(r => /*#__PURE__*/React.createElement("button", {
    key: r,
    onClick: () => setRange(r),
    style: {
      flex: 1,
      height: 32,
      borderRadius: 8,
      border: 'none',
      cursor: 'pointer',
      fontFamily: 'var(--font-body)',
      fontWeight: 500,
      fontSize: 13,
      background: range === r ? 'var(--color-primary)' : 'transparent',
      color: range === r ? '#fff' : 'var(--color-text-secondary)',
      transition: 'background 120ms ease'
    }
  }, r)))), /*#__PURE__*/React.createElement("div", {
    style: {
      display: 'flex',
      gap: 16,
      marginTop: 16
    }
  }, [['Market cap', a.mcap], ['24h volume', a.vol], ['Circulating', a.supply]].map(([k, v]) => /*#__PURE__*/React.createElement(Card, {
    key: k,
    padding: 16,
    style: {
      flex: 1
    }
  }, /*#__PURE__*/React.createElement("div", {
    style: {
      fontSize: 12,
      fontWeight: 500,
      letterSpacing: '0.06em',
      textTransform: 'uppercase',
      color: 'var(--color-neutral)'
    }
  }, k), /*#__PURE__*/React.createElement("div", {
    className: "mono",
    style: {
      fontSize: 16,
      fontWeight: 500,
      marginTop: 6
    }
  }, v))))), /*#__PURE__*/React.createElement(Card, {
    padding: 20,
    style: {
      flex: '1 1 300px',
      alignSelf: 'flex-start',
      position: 'sticky',
      top: 88
    }
  }, /*#__PURE__*/React.createElement("div", {
    style: {
      display: 'flex',
      gap: 8,
      marginBottom: 18
    }
  }, /*#__PURE__*/React.createElement(Button, {
    fullWidth: true
  }, "Buy"), /*#__PURE__*/React.createElement(Button, {
    variant: "secondary",
    fullWidth: true
  }, "Sell")), /*#__PURE__*/React.createElement("label", {
    style: {
      fontSize: 12,
      fontWeight: 500,
      letterSpacing: '0.06em',
      textTransform: 'uppercase',
      color: 'var(--color-neutral)'
    }
  }, "Amount"), /*#__PURE__*/React.createElement("div", {
    style: {
      marginTop: 8
    }
  }, /*#__PURE__*/React.createElement(Input, {
    mono: true,
    placeholder: "0.00",
    value: amount,
    onChange: e => setAmount(e.target.value),
    rightAddon: "USD"
  })), /*#__PURE__*/React.createElement("div", {
    style: {
      display: 'flex',
      gap: 6,
      margin: '12px 0 18px'
    }
  }, ['$50', '$100', '$500', 'Max'].map(q => /*#__PURE__*/React.createElement("button", {
    key: q,
    onClick: () => setAmount(q.replace('$', '')),
    style: {
      flex: 1,
      height: 32,
      borderRadius: 8,
      cursor: 'pointer',
      background: 'var(--glass-input)',
      border: '1px solid var(--color-border)',
      fontFamily: 'var(--font-mono)',
      fontSize: 13,
      color: 'var(--color-text-primary)'
    }
  }, q))), /*#__PURE__*/React.createElement("div", {
    style: {
      display: 'flex',
      justifyContent: 'space-between',
      fontSize: 13,
      color: 'var(--color-text-secondary)',
      marginBottom: 6
    }
  }, /*#__PURE__*/React.createElement("span", null, "You receive"), /*#__PURE__*/React.createElement("span", {
    className: "mono"
  }, "\u2248 ", amount ? (Number(amount.replace(/[^0-9.]/g, '')) / a.price).toFixed(6) : '0.000000', " ", ticker)), /*#__PURE__*/React.createElement("div", {
    style: {
      display: 'flex',
      justifyContent: 'space-between',
      fontSize: 13,
      color: 'var(--color-text-secondary)',
      marginBottom: 18
    }
  }, /*#__PURE__*/React.createElement("span", null, "Network fee"), /*#__PURE__*/React.createElement("span", {
    className: "mono"
  }, "$1.20")), /*#__PURE__*/React.createElement(Button, {
    fullWidth: true,
    onClick: onTrade
  }, "Preview buy"))));
}
window.AssetDetailScreen = AssetDetailScreen;
})(); } catch (e) { __ds_ns.__errors.push({ path: "ui_kits/exchange/AssetDetailScreen.jsx", error: String((e && e.message) || e) }); }

// ui_kits/exchange/PortfolioScreen.jsx
try { (() => {
function _extends() { return _extends = Object.assign ? Object.assign.bind() : function (n) { for (var e = 1; e < arguments.length; e++) { var t = arguments[e]; for (var r in t) ({}).hasOwnProperty.call(t, r) && (n[r] = t[r]); } return n; }, _extends.apply(null, arguments); }
const {
  Card,
  AssetRow,
  Chip,
  CoinIcon,
  Button
} = window.CryptoBlueGlassDesignSystem_02fe9d;
const MARKETS = [{
  ticker: 'BTC',
  name: 'Bitcoin',
  price: '$64,210.50',
  change: 2.41
}, {
  ticker: 'ETH',
  name: 'Ethereum',
  price: '$3,180.22',
  change: -1.08
}, {
  ticker: 'SOL',
  name: 'Solana',
  price: '$147.90',
  change: 5.67
}, {
  ticker: 'USDC',
  name: 'USD Coin',
  price: '$1.00',
  change: 0.01
}, {
  ticker: 'XRP',
  name: 'XRP',
  price: '$0.6124',
  change: -2.93
}, {
  ticker: 'AVAX',
  name: 'Avalanche',
  price: '$38.05',
  change: 1.24
}];

// Tiny inline sparkline
function Spark({
  up
}) {
  const pts = up ? '0,16 12,12 24,14 36,6 48,8 60,2' : '0,4 12,8 24,6 36,12 48,10 60,16';
  return /*#__PURE__*/React.createElement("svg", {
    width: "64",
    height: "20",
    viewBox: "0 0 60 20",
    fill: "none"
  }, /*#__PURE__*/React.createElement("polyline", {
    points: pts,
    fill: "none",
    stroke: up ? 'var(--color-success)' : 'var(--color-error)',
    strokeWidth: "1.6",
    strokeLinecap: "round",
    strokeLinejoin: "round"
  }));
}
function PortfolioScreen({
  onSelect
}) {
  return /*#__PURE__*/React.createElement("div", {
    style: {
      maxWidth: 1100,
      margin: '0 auto',
      padding: '32px 24px 64px'
    }
  }, /*#__PURE__*/React.createElement("div", {
    style: {
      display: 'flex',
      gap: 16,
      marginBottom: 32,
      flexWrap: 'wrap'
    }
  }, /*#__PURE__*/React.createElement(Card, {
    padding: 24,
    style: {
      flex: '2 1 380px'
    }
  }, /*#__PURE__*/React.createElement("div", {
    style: {
      fontSize: 12,
      fontWeight: 500,
      letterSpacing: '0.06em',
      textTransform: 'uppercase',
      color: 'var(--color-neutral)'
    }
  }, "Total balance"), /*#__PURE__*/React.createElement("div", {
    className: "mono",
    style: {
      fontSize: 40,
      fontWeight: 500,
      letterSpacing: '-0.02em',
      color: 'var(--color-text-primary)',
      margin: '6px 0 10px'
    }
  }, "$84,217.40"), /*#__PURE__*/React.createElement("div", {
    style: {
      display: 'flex',
      alignItems: 'center',
      gap: 10
    }
  }, /*#__PURE__*/React.createElement(Chip, {
    tone: "positive",
    showArrow: true
  }, "3.18%"), /*#__PURE__*/React.createElement("span", {
    className: "mono",
    style: {
      fontSize: 14,
      color: 'var(--color-text-secondary)'
    }
  }, "+$2,594.10 today")), /*#__PURE__*/React.createElement("div", {
    style: {
      display: 'flex',
      gap: 12,
      marginTop: 22
    }
  }, /*#__PURE__*/React.createElement(Button, {
    onClick: () => onSelect && onSelect('BTC')
  }, "Buy"), /*#__PURE__*/React.createElement(Button, {
    variant: "secondary"
  }, "Sell"), /*#__PURE__*/React.createElement(Button, {
    variant: "ghost"
  }, "Send"))), /*#__PURE__*/React.createElement(Card, {
    padding: 24,
    style: {
      flex: '1 1 260px'
    }
  }, /*#__PURE__*/React.createElement("div", {
    style: {
      fontSize: 12,
      fontWeight: 500,
      letterSpacing: '0.06em',
      textTransform: 'uppercase',
      color: 'var(--color-neutral)'
    }
  }, "Allocation"), /*#__PURE__*/React.createElement("div", {
    style: {
      display: 'flex',
      flexDirection: 'column',
      gap: 14,
      marginTop: 18
    }
  }, [['BTC', 'Bitcoin', 52, 'var(--color-primary)'], ['ETH', 'Ethereum', 28, '#627EEA'], ['SOL', 'Solana', 12, '#9945FF'], ['USDC', 'Cash', 8, 'var(--color-neutral)']].map(([t, n, pct, c]) => /*#__PURE__*/React.createElement("div", {
    key: t
  }, /*#__PURE__*/React.createElement("div", {
    style: {
      display: 'flex',
      justifyContent: 'space-between',
      marginBottom: 5
    }
  }, /*#__PURE__*/React.createElement("span", {
    style: {
      fontWeight: 500,
      fontSize: 14
    }
  }, n), /*#__PURE__*/React.createElement("span", {
    className: "mono",
    style: {
      fontSize: 13,
      color: 'var(--color-text-secondary)'
    }
  }, pct, "%")), /*#__PURE__*/React.createElement("div", {
    style: {
      height: 6,
      borderRadius: 9999,
      background: 'rgba(138,145,158,0.18)'
    }
  }, /*#__PURE__*/React.createElement("div", {
    style: {
      width: pct + '%',
      height: '100%',
      borderRadius: 9999,
      background: c
    }
  }))))))), /*#__PURE__*/React.createElement("div", {
    style: {
      display: 'flex',
      alignItems: 'center',
      justifyContent: 'space-between',
      marginBottom: 16
    }
  }, /*#__PURE__*/React.createElement("h2", null, "Markets"), /*#__PURE__*/React.createElement(Button, {
    variant: "ghost",
    size: "sm"
  }, "See all")), /*#__PURE__*/React.createElement(Card, {
    padding: 8
  }, /*#__PURE__*/React.createElement("div", {
    style: {
      display: 'flex',
      padding: '6px 16px 10px',
      fontSize: 12,
      fontWeight: 500,
      letterSpacing: '0.06em',
      textTransform: 'uppercase',
      color: 'var(--color-neutral)'
    }
  }, /*#__PURE__*/React.createElement("span", {
    style: {
      flex: 1
    }
  }, "Asset"), /*#__PURE__*/React.createElement("span", {
    style: {
      width: 80,
      textAlign: 'right'
    }
  }, "7d"), /*#__PURE__*/React.createElement("span", {
    style: {
      width: 200,
      textAlign: 'right'
    }
  }, "Price \xB7 24h")), MARKETS.map(m => /*#__PURE__*/React.createElement(AssetRow, _extends({
    key: m.ticker
  }, m, {
    onClick: () => onSelect && onSelect(m.ticker),
    sparkline: /*#__PURE__*/React.createElement(Spark, {
      up: m.change >= 0
    })
  })))));
}
window.PortfolioScreen = PortfolioScreen;
})(); } catch (e) { __ds_ns.__errors.push({ path: "ui_kits/exchange/PortfolioScreen.jsx", error: String((e && e.message) || e) }); }

// ui_kits/exchange/TradeModal.jsx
try { (() => {
const {
  Button,
  CoinIcon,
  Checkbox
} = window.CryptoBlueGlassDesignSystem_02fe9d;
function TradeModal({
  ticker = 'BTC',
  onClose,
  onConfirm
}) {
  const [done, setDone] = React.useState(false);
  return /*#__PURE__*/React.createElement("div", {
    style: {
      position: 'fixed',
      inset: 0,
      zIndex: 100,
      background: 'rgba(5,15,26,0.32)',
      backdropFilter: 'blur(4px)',
      display: 'flex',
      alignItems: 'center',
      justifyContent: 'center',
      padding: 24
    },
    onClick: onClose
  }, /*#__PURE__*/React.createElement("div", {
    onClick: e => e.stopPropagation(),
    style: {
      width: 420,
      maxWidth: '100%',
      background: 'var(--color-surface-solid)',
      borderRadius: 'var(--radius-xl)',
      border: '1px solid var(--color-border)',
      boxShadow: 'var(--elev-3)',
      padding: 28
    }
  }, !done ? /*#__PURE__*/React.createElement(React.Fragment, null, /*#__PURE__*/React.createElement("h2", {
    style: {
      marginBottom: 4
    }
  }, "Confirm purchase"), /*#__PURE__*/React.createElement("p", {
    style: {
      color: 'var(--color-text-secondary)',
      fontSize: 14,
      marginTop: 0,
      marginBottom: 22
    }
  }, "Review the details before you buy."), /*#__PURE__*/React.createElement("div", {
    style: {
      display: 'flex',
      alignItems: 'center',
      gap: 12,
      padding: '16px 0',
      borderTop: '1px solid var(--color-border)',
      borderBottom: '1px solid var(--color-border)'
    }
  }, /*#__PURE__*/React.createElement(CoinIcon, {
    ticker: ticker,
    size: 40
  }), /*#__PURE__*/React.createElement("div", {
    style: {
      flex: 1
    }
  }, /*#__PURE__*/React.createElement("div", {
    style: {
      fontWeight: 700
    }
  }, "Buy ", ticker), /*#__PURE__*/React.createElement("div", {
    className: "mono",
    style: {
      fontSize: 13,
      color: 'var(--color-text-secondary)'
    }
  }, "0.001558 ", ticker)), /*#__PURE__*/React.createElement("div", {
    className: "mono",
    style: {
      fontSize: 18,
      fontWeight: 500
    }
  }, "$100.00")), [['Price', '$64,210.50'], ['Network fee', '$1.20'], ['Total', '$101.20']].map(([k, v], i) => /*#__PURE__*/React.createElement("div", {
    key: k,
    style: {
      display: 'flex',
      justifyContent: 'space-between',
      padding: '10px 0',
      fontSize: 14,
      fontWeight: i === 2 ? 700 : 400,
      color: i === 2 ? 'var(--color-text-primary)' : 'var(--color-text-secondary)'
    }
  }, /*#__PURE__*/React.createElement("span", null, k), /*#__PURE__*/React.createElement("span", {
    className: "mono",
    style: {
      fontWeight: 500,
      color: 'var(--color-text-primary)'
    }
  }, v))), /*#__PURE__*/React.createElement("div", {
    style: {
      display: 'flex',
      gap: 10,
      marginTop: 20
    }
  }, /*#__PURE__*/React.createElement(Button, {
    variant: "secondary",
    fullWidth: true,
    onClick: onClose
  }, "Cancel"), /*#__PURE__*/React.createElement(Button, {
    fullWidth: true,
    onClick: () => setDone(true)
  }, "Confirm buy"))) : /*#__PURE__*/React.createElement("div", {
    style: {
      textAlign: 'center',
      padding: '12px 0'
    }
  }, /*#__PURE__*/React.createElement("div", {
    style: {
      width: 64,
      height: 64,
      borderRadius: 9999,
      background: 'var(--color-success-tint)',
      display: 'flex',
      alignItems: 'center',
      justifyContent: 'center',
      margin: '0 auto 18px'
    }
  }, /*#__PURE__*/React.createElement("svg", {
    width: "30",
    height: "30",
    viewBox: "0 0 24 24",
    fill: "none"
  }, /*#__PURE__*/React.createElement("path", {
    d: "M5 12.5l4.5 4.5L19 7",
    stroke: "var(--color-success)",
    strokeWidth: "2.6",
    strokeLinecap: "round",
    strokeLinejoin: "round"
  }))), /*#__PURE__*/React.createElement("h2", {
    style: {
      marginBottom: 6
    }
  }, "Purchase complete"), /*#__PURE__*/React.createElement("p", {
    style: {
      color: 'var(--color-text-secondary)',
      fontSize: 14,
      marginTop: 0,
      marginBottom: 24
    }
  }, "You bought ", /*#__PURE__*/React.createElement("span", {
    className: "mono"
  }, "0.001558 ", ticker), " for $100.00"), /*#__PURE__*/React.createElement(Button, {
    fullWidth: true,
    onClick: () => {
      setDone(false);
      onConfirm && onConfirm();
    }
  }, "Done"))));
}
window.TradeModal = TradeModal;
})(); } catch (e) { __ds_ns.__errors.push({ path: "ui_kits/exchange/TradeModal.jsx", error: String((e && e.message) || e) }); }

__ds_ns.Button = __ds_scope.Button;

__ds_ns.Card = __ds_scope.Card;

__ds_ns.Chip = __ds_scope.Chip;

__ds_ns.AssetRow = __ds_scope.AssetRow;

__ds_ns.CoinIcon = __ds_scope.CoinIcon;

__ds_ns.Tooltip = __ds_scope.Tooltip;

__ds_ns.Checkbox = __ds_scope.Checkbox;

__ds_ns.Input = __ds_scope.Input;

__ds_ns.SearchField = __ds_scope.SearchField;

__ds_ns.TopNav = __ds_scope.TopNav;

})();
