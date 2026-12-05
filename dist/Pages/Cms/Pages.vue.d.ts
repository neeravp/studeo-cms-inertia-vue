import type { CmsPageRow, CmsSelectOption, CmsSeoPreview, CmsShellProps } from '../../types';
type __VLS_Props = {
    rows: CmsPageRow[];
    parentOptions: CmsSelectOption[];
    blueprintOptions: CmsSelectOption[];
    statusOptions: CmsSelectOption[];
    visibilityOptions: CmsSelectOption[];
    statusFilter: string;
    selectedSeoPreview: CmsSeoPreview | null;
    shell: CmsShellProps;
    title: string;
    robots: string;
};
declare const __VLS_export: import("vue").DefineComponent<__VLS_Props, {}, {}, {}, {}, import("vue").ComponentOptionsMixin, import("vue").ComponentOptionsMixin, {}, string, import("vue").PublicProps, Readonly<__VLS_Props> & Readonly<{}>, {}, {}, {}, {}, string, import("vue").ComponentProvideOptions, false, {}, any>;
declare const _default: typeof __VLS_export;
export default _default;
