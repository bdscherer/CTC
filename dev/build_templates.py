import os
import os.path
D = os.path.join(os.path.dirname(os.path.abspath(__file__)), 'src')
os.makedirs(os.path.join(D, 'parts'), exist_ok=True); os.makedirs(os.path.join(D, 'templates'), exist_ok=True)

header = '''<!-- wp:group {"tagName":"header","className":"ctc-header","style":{"position":{"type":"sticky","top":"0px"},"spacing":{"padding":{"top":"14px","bottom":"14px"}},"border":{"bottom":{"color":"var:preset|color|ink","width":"1px"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<header class="wp-block-group ctc-header has-base-background-color has-background">
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"40px"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group">
<!-- wp:site-logo {"width":40,"shouldSyncIcon":false} /-->
<!-- wp:site-title {"level":0} /-->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"26px"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group">
<!-- wp:navigation {"overlayMenu":"mobile","style":{"spacing":{"blockGap":"26px"}},"layout":{"type":"flex","justifyContent":"right","flexWrap":"wrap"}} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</header>
<!-- /wp:group -->
'''
footer = '''<!-- wp:group {"tagName":"footer","className":"ctc-footer","style":{"spacing":{"padding":{"top":"clamp(48px, 6vw, 72px)","bottom":"clamp(40px, 5vw, 56px)"}},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"backgroundColor":"ink","textColor":"base","layout":{"type":"constrained"}} -->
<footer class="wp-block-group ctc-footer has-base-color has-ink-background-color has-text-color has-background has-link-color">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"64px","top":"32px"}}}} -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:site-tagline {"className":"ctc-measure-short","style":{"typography":{"fontSize":"clamp(28px, 3.4vw, 46px)","textTransform":"none","letterSpacing":"-0.025em","fontWeight":"300","lineHeight":"1.12"}},"textColor":"base","fontFamily":"serif"} /-->
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"240px"} -->
<div class="wp-block-column" style="flex-basis:240px">
<!-- wp:navigation {"overlayMenu":"never","className":"is-style-stacked-right","layout":{"type":"flex","orientation":"vertical","justifyContent":"right"}} /-->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:separator {"className":"is-style-on-dark","style":{"spacing":{"margin":{"top":"64px","bottom":"24px"}}}} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-on-dark" style="margin-top:64px;margin-bottom:24px"/>
<!-- /wp:separator -->
<!-- wp:group {"style":{"typography":{"fontSize":"12px","letterSpacing":"0.06em"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group" style="font-size:12px;letter-spacing:0.06em">
<!-- wp:site-title {"level":0,"style":{"typography":{"fontSize":"12px","letterSpacing":"0.06em","fontWeight":"400"}},"fontFamily":"sans"} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</footer>
<!-- /wp:group -->
'''
open(os.path.join(D, 'parts/header.html'),'w').write(header)
open(os.path.join(D, 'parts/footer.html'),'w').write(footer)

H = '<!-- wp:template-part {"slug":"header","tagName":"header","area":"header"} /-->'
F = '<!-- wp:template-part {"slug":"footer","tagName":"footer","area":"footer"} /-->'
def page(inner, layout='constrained'):
    return H + '\n<!-- wp:group {"tagName":"main","align":"full","layout":{"type":"' + layout + '"}} -->\n<main class="wp-block-group alignfull">\n' + inner + '\n</main>\n<!-- /wp:group -->\n' + F + '\n'
def head(inner):
    return ('<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"clamp(56px, 8vw, 96px)","bottom":"clamp(48px, 7vw, 88px)"}},"border":{"bottom":{"color":"var:preset|color|ink","width":"1px"}}},"layout":{"type":"constrained"}} -->\n'
            '<div class="wp-block-group alignfull">\n' + inner + '\n</div>\n<!-- /wp:group -->')
def body(inner, extra=''):
    return ('<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"' + extra + '}} -->\n'
            '<div class="wp-block-group alignfull">\n' + inner + '\n</div>\n<!-- /wp:group -->')
title = '<!-- wp:post-title {"level":1,"align":"wide"} /-->'
pc = '<!-- wp:post-content {"layout":{"type":"constrained"}} /-->'
comments = '''<!-- wp:comments -->
<div class="wp-block-comments">
<!-- wp:comments-title /-->
<!-- wp:comment-template -->
<!-- wp:group {"style":{"spacing":{"padding":{"top":"20px","bottom":"20px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="padding-top:20px;padding-bottom:20px">
<!-- wp:comment-author-name /-->
<!-- wp:comment-date /-->
<!-- wp:comment-content /-->
<!-- wp:comment-reply-link /-->
</div>
<!-- /wp:group -->
<!-- /wp:comment-template -->
<!-- wp:comments-pagination -->
<!-- wp:comments-pagination-previous /-->
<!-- wp:comments-pagination-numbers /-->
<!-- wp:comments-pagination-next /-->
<!-- /wp:comments-pagination -->
<!-- wp:post-comments-form /-->
</div>
<!-- /wp:comments -->'''
pat = lambda s: '<!-- wp:pattern {"slug":"cornerstone/' + s + '"} /-->'
T = {
 'page': page(head(title) + '\n' + body(pc)),
 'page-narrow': page(head(title) + '\n' + body(pc, ',"contentSize":"640px"')),
 'page-sections': page('<!-- wp:post-content {"align":"full","layout":{"type":"constrained"}} /-->', 'default'),
 'single': page(head('<!-- wp:post-date {"className":"alignwide"} /-->\n' + title) + '\n' + body(
     '<!-- wp:post-featured-image {"style":{"spacing":{"margin":{"bottom":"40px"}}}} /-->\n' + pc +
     '\n<!-- wp:post-terms {"term":"category","style":{"spacing":{"margin":{"top":"48px"}}}} /-->\n<!-- wp:post-terms {"term":"post_tag"} /-->\n' + comments)),
 'archive': page(head('<!-- wp:query-title {"type":"archive","align":"wide"} /-->\n<!-- wp:term-description {"align":"wide"} /-->') + '\n' + pat('hidden-posts')),
 'search': page(head('<!-- wp:query-title {"type":"search","align":"wide"} /-->') + '\n' + pat('hidden-posts')),
 'index': page(pat('hidden-posts')),
 '404': page(pat('hidden-404')),
 'single-ctc_event': page(pat('hidden-event-single')),
 'archive-ctc_event': page(pat('hidden-events-archive')),
}
for k, v in T.items():
    open(os.path.join(D, 'templates', k + '.html'), 'w').write(v)
print(sorted(T))
