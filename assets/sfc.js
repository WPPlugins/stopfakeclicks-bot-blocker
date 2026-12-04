(function(){
var s=document.currentScript;if(!s)return;var k=s.getAttribute("data-sfc");if(!k)return;
var hm=0;function hu(e){if(hm||(e&&e.isTrusted===false))return;hm=1;try{window.sfc_human=1;(window.dataLayer=window.dataLayer||[]).push({event:"sfc_human"})}catch(x){}}
["mousemove","touchstart","pointerdown","scroll"].forEach(function(t){addEventListener(t,hu,{passive:true,capture:true})});
var E="https://api.stopfakeclicks.com/c",LS="sfc_v",st=null,v=null,n=navigator;
function send(o){o.k=k;o.pl="woocommerce";o.t=Date.now();try{o.n=rid(4)}catch(e){}var b=JSON.stringify(o);try{if(n.sendBeacon&&n.sendBeacon(E,b))return}catch(e){}try{fetch(E,{method:"POST",body:b,keepalive:true,mode:"no-cors"})}catch(e){}}
function rid(l){var a=new Uint8Array(l||12);crypto.getRandomValues(a);var h="";for(var i=0;i<a.length;i++)h+=("0"+a[i].toString(16)).slice(-2);return h}
try{st=(typeof window.wp_has_consent==="function"&&!window.wp_has_consent("statistics"))?null:window.localStorage;var sv=JSON.parse(st.getItem(LS)||"null");if(sv&&sv.t>Date.now()-2592e6)v=sv.v}catch(e){}
var q=new URLSearchParams(location.search),cid=q.get("gclid")||q.get("gbraid")||q.get("wbraid");
if(cid){v=rid();try{st&&st.setItem(LS,JSON.stringify({v:v,t:Date.now()}))}catch(e){}
var X={},xk=["kw","pl","nw"];for(var xi=0;xi<3;xi++){var xv=q.get("sfc_"+xk[xi]);if(xv)X[xk[xi]]=xv.slice(0,120)}
send({e:"land",v:v,cid:cid.slice(0,200),p:location.pathname.slice(0,200),r:document.referrer.slice(0,200),h:{wd:!!n.webdriver,nl:!(n.languages&&n.languages.length),zs:!(screen.width&&screen.height)},x:X})}
try{var pc=window.Shopify&&window.Shopify.customerPrivacy,na=(pc&&pc.analyticsProcessingAllowed&&!pc.analyticsProcessingAllowed())||(typeof window.wp_has_consent==="function"&&!window.wp_has_consent("statistics-anonymous"));
if(!na)fetch(E.slice(0,-2)+"/v?k="+encodeURIComponent(k)).then(function(r){return r.json()}).then(function(c){if(!c||!c.v)return;var rh="";try{rh=document.referrer?new URL(document.referrer).hostname:""}catch(e){}
send({e:"view",p:location.pathname.slice(0,200),r:rh.slice(0,100),u:(q.get("utm_source")||"").slice(0,60),m:(q.get("utm_medium")||"").slice(0,30),a:cid||q.get("msclkid")?1:0,wd:!!n.webdriver})}).catch(function(){})}catch(e){}
if(!v)return;
var t0=Date.now(),sc=0,pv=/\/products?\//.test(location.pathname)?1:0;
var B={vm:0,fi:-1,mv:0,tc:0,ck:0,sy:0},D=document,vs=D.visibilityState==="visible"?t0:0;
function seen(){if(vs){var x=Date.now();B.vm+=x-vs;vs=x}}
D.addEventListener("visibilitychange",function(){if(D.visibilityState==="visible")vs=Date.now();else{seen();vs=0}});
function inp(k,e){if(e&&e.isTrusted===false)return;if(B.fi<0)B.fi=Date.now()-t0;if(B[k]<500)B[k]++}
var o={passive:true,capture:true};
addEventListener("mousemove",function(e){inp("mv",e)},o);addEventListener("touchstart",function(e){inp("tc",e)},o);addEventListener("pointerdown",function(e){inp("ck",e)},o);
addEventListener("scroll",function(e){inp("sy",e);var d=D.documentElement;if(!sc&&(scrollY+innerHeight)/Math.max(1,d.scrollHeight)>0.35)sc=1},o);
var KN=0,KT={},KH=[],FL=[],KS=new Set,AF=new Set;
function fe(t){try{return t.closest("input,textarea,select,[contenteditable]")}catch(x){}}
function af(f){try{f.matches(":autofill")&&AF.add(f)}catch(x){try{f.matches(":-webkit-autofill")&&AF.add(f)}catch(y){}}}
addEventListener("keydown",function(e){if(!e.isTrusted||e.repeat)return;if(KN<500)KN++;KT[e.code||e.keyCode]=e.timeStamp;var f=fe(e.target);f&&KS.add(f)},o);
addEventListener("keyup",function(e){var c=e.code||e.keyCode,s=KT[c];if(!e.isTrusted||s==null)return;delete KT[c];KH.length<99&&KH.push(e.timeStamp-s)},o);
["paste","drop"].forEach(function(t){addEventListener(t,function(e){var f=e.isTrusted&&fe(e.target);f&&KS.add(f)},o)});
["input","change"].forEach(function(t){addEventListener(t,function(e){var f=e.isTrusted&&fe(e.target);if(f){FL.indexOf(f)<0&&FL.length<50&&FL.push(f);af(f)}},o)});
function kb(){var z=0,h=KH.slice().sort(function(a,b){return a-b});FL.forEach(function(f){af(f);if(!KS.has(f)&&!AF.has(f)&&(f.isContentEditable||f.tagName=="TEXTAREA"||/^(text|email|tel|search|url|password)$/.test(f.type)))z++});return{n:KN,h:h.length?Math.round(h[h.length>>1]):-1,f:FL.length,z:z}}
var fp=null,fq=0;
function ok(){try{if(s.getAttribute("data-fp")==="off")return 0;if(typeof wp_has_consent==="function"&&!wp_has_consent("marketing"))return 0;var cp=window.Shopify&&Shopify.customerPrivacy;if(cp&&cp.marketingAllowed&&!cp.marketingAllowed())return 0}catch(e){return 0}return 1}
function mk(){if(fp||fq||!ok()||!window.crypto||!crypto.subtle||!window.TextEncoder)return;fq=1;try{
var p=[n.userAgent,n.language,(n.languages||[]).join(),screen.width+"x"+screen.height+"x"+screen.colorDepth,window.devicePixelRatio,new Date().getTimezoneOffset(),Intl.DateTimeFormat().resolvedOptions().timeZone,n.hardwareConcurrency,n.deviceMemory,n.maxTouchPoints,n.platform];
var c=D.createElement("canvas");c.width=220;c.height=30;var x=c.getContext("2d");if(x){x.textBaseline="top";x.font="14px Arial";x.fillStyle="#f60";x.fillRect(100,1,60,20);x.fillStyle="#069";x.fillText("stopfakeclicks <1.0> Wq",2,2);x.fillStyle="rgba(102,204,0,0.7)";x.fillText("stopfakeclicks <1.0> Wq",4,8);p.push(c.toDataURL())}
var g=gl();if(g)p.push.apply(p,g);
crypto.subtle.digest("SHA-256",new TextEncoder().encode(p.join("~"))).then(function(h){var a=new Uint8Array(h),o="";for(var i=0;i<8;i++)o+=("0"+a[i].toString(16)).slice(-2);fp=o},function(){})}catch(e){}}
var G,A=null,cd=0;
function gl(){if(G===void 0){G=null;try{var g=D.createElement("canvas").getContext("webgl");if(g){var r=g.getExtension("WEBGL_debug_renderer_info");G=[g.getParameter(g.VERSION),g.getParameter(g.SHADING_LANGUAGE_VERSION),g.getParameter(g.MAX_TEXTURE_SIZE),r?g.getParameter(r.UNMASKED_VENDOR_WEBGL)+"|"+g.getParameter(r.UNMASKED_RENDERER_WEBGL):""];var l=g.getExtension("WEBGL_lose_context");l&&l.loseContext()}}catch(e){}}return G}
function os(s){return/iP(hone|ad|od)/.test(s)?4:/Windows/.test(s)?1:/Mac/.test(s)?2:/Linux|Android|CrOS|Chrom/.test(s)?3:0}
function au(){if(A!==null)return;A=0;var u=n.userAgent,w=window,b=0,T=function(f){try{f()}catch(e){}};
T(function(){if(/Chrom(e|ium)\//.test(u)){var e=new Error("");Object.defineProperty(e,"name",{get:function(){cd=1;return"Error"}});console.debug({e:e})}});
T(function(){var R=/^(\$?cdc_|\$chrome_asyncScriptInfo|__(webdriver|selenium|driver|fxdriver|nightmare)|_Selenium_IDE_Recorder|callPhantom|_phantom|domAutomation)/,E=D.documentElement;if(Object.getOwnPropertyNames(w).concat(Object.getOwnPropertyNames(D)).some(function(k){return R.test(k)})||["selenium","webdriver","driver"].some(function(k){return E.getAttribute(k)!==null}))b|=2});
T(function(){if(!outerWidth&&!outerHeight&&D.hasFocus())b|=4});
T(function(){if(/Chrome\//.test(u)&&!/Android/.test(u)&&!n.plugins.length)b|=8});
T(function(){var g=gl();if(g&&/SwiftShader|llvmpipe|Mesa OffScreen|Brian Paul/i.test(g[3]))b|=16});
T(function(){if(Notification.permission==="denied")n.permissions.query({name:"notifications"}).then(function(p){if(p.state==="prompt")A|=32},function(){})});
T(function(){if(/Chrome|Safari/.test(u)&&n.productSub!=="20030107")b|=64});
T(function(){var P=w.process;if(/Electron/.test(u)||P&&(P.versions&&P.versions.electron||P.type==="renderer"))b|=128});
T(function(){var N=Navigator.prototype;["webdriver","languages","platform","hardwareConcurrency","userAgent","plugins"].forEach(function(k){var d=Object.getOwnPropertyDescriptor(N,k);if(Object.getOwnPropertyDescriptor(n,k)||d&&d.get&&Function.prototype.toString.call(d.get).indexOf("[native code]")<0)b|=256})});
T(function(){var x=os(u),y=os(n.userAgentData.platform);if(x&&y&&x!==y)b|=512});
A|=b}
function ix(){au();mk()}
window.requestIdleCallback?requestIdleCallback(ix,{timeout:3e3}):setTimeout(ix,1e3);
function eng(e){seen();if(!fp)mk();au();var o={e:e,v:v,s:Math.round((Date.now()-t0)/1e3),sc:sc,pv:pv,p:location.pathname.slice(0,200),b:{vm:Math.min(B.vm,36e5),fi:B.fi,mv:B.mv,tc:B.tc,ck:B.ck,sy:B.sy}};if(fp)o.f=fp;o.a=A|cd;if(KN||FL.length)o.kb=kb();send(o)}
setTimeout(function(){eng("engage")},1e4);addEventListener("pagehide",function(){eng("leave")});
var carted=0;function cart(){if(carted)return;carted=1;send({e:"cart",v:v})}
var bought=0;function buy(){if(bought)return;bought=1;send({e:"purchase",v:v})}
var of=window.fetch;if(of){window.fetch=function(u){try{var url=typeof u==="string"?u:(u&&u.url)||"";if(/\/cart\/add/.test(url))cart()}catch(e){}return of.apply(this,arguments)}}
document.addEventListener("submit",function(ev){var f=ev.target;if(f&&f.action&&/\/cart\/add/.test(f.action))cart()},true);
document.addEventListener("click",function(ev){var t=ev.target&&ev.target.closest&&ev.target.closest('.add_to_cart_button,.single_add_to_cart_button,[name="add-to-cart"],[name="add"]');if(t)cart()},true);
if(window.jQuery)window.jQuery(document.body).on("added_to_cart",cart);
if(/\/(thank_you|thank-you|orders\/|checkout\/order-received)/.test(location.pathname))buy();
function dl(a){try{if(!a)return;var g=a[0]==="event",e=g?a[1]:a.event,p=(g?a[2]:a)||{};p=p.ecommerce||p;if(e==="add_to_cart")cart();else if(e==="purchase"||(e==="conversion"&&p.transaction_id))buy()}catch(x){}}
try{var L=window.dataLayer=window.dataLayer||[];for(var i=0;i<L.length;i++)dl(L[i]);var lp=L.push;L.push=function(){for(var j=0;j<arguments.length;j++)dl(arguments[j]);return lp.apply(L,arguments)}}catch(x){}
window.sfc={cart:cart,purchase:buy};
})();