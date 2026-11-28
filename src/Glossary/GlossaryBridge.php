<?php

namespace Klxm\FluidPlus\Glossary;

use Klxm\Fluid\ApiError;
use Klxm\Fluid\Data\FluidBlocks;
use Klxm\Fluid\Data\RecordBlocks;
use Klxm\Fluid\Editing;
use Klxm\Fluid\Extension\AsFluidApi;
use Klxm\Fluid\Kit;
use Klxm\Glossary\Glossary;
use Redaxo\Core\Content\Article;
use Redaxo\Core\ExtensionPoint\Extension;
use Redaxo\Core\ExtensionPoint\ExtensionPoint;
use Redaxo\Core\Http\Request;
use Redaxo\Core\Security\User;
use Redaxo\Core\Translation\I18n;

use function array_map;
use function class_exists;
use function is_array;
use function mb_strtolower;
use function trim;

/**
 * Connects the addon glossary with fluid: quick glossary in the editor (menu ⋯ → Glossar, Alt+G), element „Glossar“
 * of the kits as overview page, fluid blocks as long text, the kit's stylesheet and script for the tooltips, no
 * marking while editing, glossary terms in interactive images. The addon glossary itself knows nothing about fluid.
 */
final class GlossaryBridge
{
    public const string BLOCK = 'fluid.glossary';

    public static function boot(): void
    {
        if (!class_exists(Glossary::class)) {
            return;
        }
        Extension::register('GLOSSARY_PAGE_MODULES', static fn (ExtensionPoint $ep): array => [...(array) $ep->subject, self::BLOCK]);
        // never mark while editing on the website
        Extension::register('GLOSSARY_ANNOTATE', static fn (ExtensionPoint $ep): bool => false !== $ep->subject
            && !Editing::active() && !(null !== Editing::user() && Editing::requested()));
        // the kit's stylesheet and script (a custom kit can replace them)
        Extension::register('GLOSSARY_ASSETS', static function (ExtensionPoint $ep): array {
            $kit = Kit::active();

            return is_file($kit->assetPath('js/glossary.js'))
                ? ['css' => $kit->assetUrl('css/glossary.css'), 'js' => $kit->assetUrl('js/glossary.js')] : (array) $ep->subject;
        });
        // long text from fluid blocks (editable on the website)
        Extension::register('GLOSSARY_TEXT_FIELD', static fn (ExtensionPoint $ep): mixed => null !== $ep->subject || !class_exists(FluidBlocks::class) ? $ep->subject
            : FluidBlocks::new((string) $ep->getParam('name'))->label((string) $ep->getParam('label'))->blocks('richtext', 'media_text', 'quote', 'faq', 'video'));
        Extension::register('GLOSSARY_LONG_HTML', static function (ExtensionPoint $ep): string {
            $field = $ep->getParam('field');

            return class_exists(FluidBlocks::class) && $field instanceof FluidBlocks
                ? RecordBlocks::render($ep->getParam('table'), $ep->getParam('record'), $field, (int) $ep->getParam('article_id')) : (string) $ep->subject;
        });
        // interactive image: glossary term of a marker (field „term“: slug or term)
        Extension::register('FLUID_HOTSPOT_TERM', static function (ExtensionPoint $ep): mixed {
            if (null !== $ep->subject || !Glossary::available()) {
                return $ep->subject;
            }
            $key = mb_strtolower(trim((string) $ep->getParam('key')));
            foreach (Glossary::terms() as $t) {
                if ($t['key'] === $key || mb_strtolower((string) $t['term']) === $key) {
                    return ['term' => $t['term'], 'short' => $t['short'], 'url' => (string) $t['url']];
                }
            }

            return null;
        });
        // quick glossary in the editor: only with permission on the table, never for guests
        Extension::register('FLUID_EDITOR_CONFIG', static function (ExtensionPoint $ep): array {
            $config = (array) $ep->subject;
            $user = $ep->getParam('user');
            if (empty($config['guest']) && $user instanceof User && Glossary::available() && Glossary::store()->canEdit($user)) {
                $config['glossary'] = ['max' => Glossary::SHORT_MAX, 'manage' => Glossary::store()->editUrl(), 'auto' => Glossary::enabled()];
            }

            return $config;
        });
    }

    /**
     * Editor API (action glossary): op = list | create | variant.
     *
     * @return array<string, mixed>
     */
    #[AsFluidApi('glossary')]
    public static function api(Article $article, User $user): array
    {
        if (!class_exists(Glossary::class) || Editing::isGuest() || !Glossary::store()->canEdit($user)) {
            throw new ApiError(I18n::rawMsg('fluid_glossary_perm'), 403);
        }
        $store = Glossary::store();
        $op = Request::post('op', 'string', 'list');
        $lang = $article->languageId;
        $msg = '';
        $id = null;
        if ('create' === $op) {
            $id = $store->create(Request::post('term', 'string', ''), Request::post('short', 'string', ''), Glossary::splitVariants(Request::post('variants', 'string', '')),
                Request::post('online', 'bool', true), Request::post('all_languages', 'bool', false) ? '' : Glossary::language($lang));
            $msg = I18n::rawMsg(Glossary::enabled() ? 'fluid_glossary_created_marked' : 'fluid_glossary_created');
        } elseif ('variant' === $op) {
            $store->addVariant(Request::post('id', 'int', 0), Request::post('variant', 'string', ''));
            $msg = I18n::rawMsg('fluid_glossary_variant_added');
        }
        $list = array_map(static fn (array $t) => ['id' => $t['id'], 'term' => $t['term'], 'short' => $t['short'], 'variants' => $t['variants'], 'online' => $t['online'],
            'url' => $t['url'], 'edit' => $store->editUrl((int) $t['id'])], Glossary::terms($lang, true));

        return ['terms' => $list, 'message' => $msg, 'id' => $id];
    }
}
