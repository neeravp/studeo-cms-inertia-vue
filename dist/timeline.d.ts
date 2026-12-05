import type { CmsTimelineEmphasis, CmsTimelinePayload } from './types';
export declare function normalizeEmphasis(value: unknown): CmsTimelineEmphasis;
export declare function formatPercent(value: unknown): string;
export declare function clampLength(start: unknown, length: unknown): string;
export declare function normalizeTimelinePayload(payload: unknown): CmsTimelinePayload;
