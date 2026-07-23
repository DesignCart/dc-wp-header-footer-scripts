<h2>Long description (GitHub README &ndash; intro)</h2>
<h3>DC WP Header&amp;Footer Scripts</h3>
<p>DC WP Header&amp;Footer Scripts is a <strong>minimal, developer-focused WordPress plugin</strong> for injecting custom scripts into the frontend markup &mdash; exactly where they belong.</p>
<p>It allows you to add scripts to:</p>
<ul>
<li>
<p><code>&lt;head&gt;</code> (<code>wp_head</code>)</p>
</li>
<li>
<p>right after <code>&lt;body&gt;</code> opens (<code>wp_body_open</code>)</p>
</li>
<li>
<p>page footer (<code>wp_footer</code>)</p>
</li>
</ul>
<p>That&rsquo;s it.<br/> No Google API integration.<br/> No OAuth.<br/> No dashboards.<br/> No upsells.</p>

<h3>Why this plugin exists</h3>
<p>Most &ldquo;analytics&rdquo; or &ldquo;tracking&rdquo; plugins try to do too much:</p>
<ul>
<li>
<p>forced Google logins</p>
</li>
<li>
<p>OAuth flows that randomly fail</p>
</li>
<li>
<p>multiple plugins for GA, Meta Pixel, Hotjar, TikTok, etc.</p>
</li>
<li>
<p>heavy admin UI and background processes</p>
</li>
</ul>
<p>In reality, <strong>all you need is a reliable way to place scripts in the correct locations</strong>.</p>
<p>This plugin was built to solve exactly that &mdash; <strong>with the smallest possible amount of code</strong>.</p>

<h3>Key principles</h3>
<ul>
<li>
<p>❌ No Google API integration</p>
</li>
<li>
<p>❌ No OAuth authorization</p>
</li>
<li>
<p>❌ No external services</p>
</li>
<li>
<p>❌ No output buffering or HTML parsing hacks</p>
</li>
<li>
<p>✅ One file</p>
</li>
<li>
<p>✅ One responsibility</p>
</li>
<li>
<p>✅ Official WordPress hooks only</p>
</li>
<li>
<p>✅ Full control over injected code</p>
</li>
</ul>

<h3>Supported hooks</h3>
<ul>
<li>
<p><code>wp_head</code> &mdash; scripts inside <code>&lt;head&gt;</code></p>
</li>
<li>
<p><code>wp_body_open</code> &mdash; scripts immediately after <code>&lt;body&gt;</code> (required for proper GTM <code>noscript</code>)</p>
</li>
<li>
<p><code>wp_footer</code> &mdash; scripts at the end of the page</p>
</li>
</ul>
<p>If your theme supports these hooks, the plugin works exactly as expected.<br/> If it doesn&rsquo;t &mdash; the issue is the theme, not the plugin.</p>

<h3>Typical use cases</h3>
<ul>
<li>
<p>Google Tag Manager (script + noscript)</p>
</li>
<li>
<p>Google Analytics (GA4)</p>
</li>
<li>
<p>Meta / Facebook Pixel</p>
</li>
<li>
<p>Hotjar</p>
</li>
<li>
<p>TikTok, LinkedIn, custom JS snippets</p>
</li>
<li>
<p>Any tracking or marketing script</p>
</li>
</ul>
<p>All handled by <strong>one plugin</strong> instead of many.</p>

<h3>Who this plugin is for</h3>
<ul>
<li>
<p>Developers</p>
</li>
<li>
<p>Technical marketers</p>
</li>
<li>
<p>Performance-focused WordPress users</p>
</li>
<li>
<p>WooCommerce stores that need stable tracking</p>
</li>
<li>
<p>Anyone who prefers <strong>explicit control over automation</strong></p>
</li>
</ul>
<p>If you know what code you&rsquo;re pasting, this plugin stays out of your way.</p>

<h3>Requirements</h3>
<ul>
<li>
<p>WordPress 5.2+ (for <code>wp_body_open</code>)</p>
</li>
<li>
<p>A theme that correctly implements:</p>
<div>
<div><code>&lt;?php wp_head(); ?&gt; &lt;?php wp_body_open(); ?&gt; &lt;?php wp_footer(); ?&gt; </code></div>
</div>
</li>
</ul>

<h3>Philosophy</h3>
<blockquote>
<p>One plugin.<br/> One responsibility.<br/> Zero magic.<br/> Full control.</p>
</blockquote>

Plugin page <a href="https://www.designcart.pl/laboratorium/285-plugin-dla-wordpress-pozwalajacy-na-dodawanie-skryptow-do-header-i-footer-strony-internetowej-dc-wp-header-footer-scripts.html">Plugin dla Wordpress pozwalający na dodawanie skryptów do header i footer strony internetowej - DC WP Header&Footer Scripts</a><br/>
<p>👨‍💻 author: <a href="https://www.designcart.pl/pawel-nosko.html">Paweł Nosko</a></p>
