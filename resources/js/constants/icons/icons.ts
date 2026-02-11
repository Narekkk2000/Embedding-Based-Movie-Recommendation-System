export const ICONS = {
    profile: 'pajamas:profile',
    add: 'mingcute:add-fill',
    close: 'material-symbols:close-rounded'
} as const;

export type IconName = keyof typeof ICONS;