import js from '@eslint/js';
import {
    defineConfigWithVueTs,
    vueTsConfigs,
} from '@vue/eslint-config-typescript';
import prettier from 'eslint-config-prettier/flat';
import vue from 'eslint-plugin-vue';
import { globalIgnores } from 'eslint/config';

export default defineConfigWithVueTs(
    globalIgnores([
        '.claude/',
        '.devhub/',
        'bootstrap/',
        'public/',
        'storage/',
        'vendor/',
    ]),
    js.configs.recommended,
    vue.configs['flat/essential'],
    vueTsConfigs.recommended,
    {
        // Inertia pages are named after their route, such as `Home`.
        files: ['resources/js/pages/**/*.vue'],
        rules: {
            'vue/multi-word-component-names': 'off',
        },
    },
    // Must stay last: turns off the rules that would contradict Prettier.
    prettier,
);
