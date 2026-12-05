import { mount } from '@vue/test-utils';
import { describe, expect, test } from 'vitest';

import { CmsTimelineBlock, CmsTimelineEditor } from '../../resources/js/index';

describe('CmsTimelineBlock and CmsTimelineEditor', () => {
    test('renders public timeline table and clamps bar width with zero editor markup', () => {
        const wrapper = mount(CmsTimelineBlock, {
            props: {
                payload: {
                    title: 'Delivery Schedule',
                    subtitle: 'Milestone overview',
                    first_column_label: 'Workstream',
                    columns: ['Q1', 'Q2'],
                    rows: [
                        { label: 'Permitting', start_pct: 70, length_pct: 60, emphasis: 'critical' },
                        { label: 'Build', start_pct: 10, length_pct: 25, emphasis: 'normal' },
                    ],
                },
            },
        });

        expect(wrapper.find('[data-cms-timeline-title]').text()).toBe('Delivery Schedule');
        expect(wrapper.find('[data-cms-timeline-editor]').exists()).toBe(false);

        const bars = wrapper.findAll('.studeo-cms-timeline-bar');
        expect(bars).toHaveLength(2);
        expect(bars[0].attributes('data-cms-timeline-emphasis')).toBe('critical');
        expect(bars[0].attributes('style')).toContain('--start: 70%');
        expect(bars[0].attributes('style')).toContain('--length: 30%');
        expect(bars[1].attributes('style')).toContain('--start: 10%');
        expect(bars[1].attributes('style')).toContain('--length: 25%');
    });

    test('updates timeline columns and rows interactively via update:modelValue', async () => {
        const wrapper = mount(CmsTimelineEditor, {
            props: {
                modelValue: {
                    title: 'Initial',
                    subtitle: '',
                    first_column_label: 'Workstream',
                    columns: ['Phase 1'],
                    rows: [{ position: 0, label: 'Alpha', start_pct: 10, length_pct: 20, emphasis: 'normal' }],
                },
            },
        });

        await wrapper.find('[data-cms-timeline-add-column]').trigger('click');
        await wrapper.find('[data-cms-timeline-add-row]').trigger('click');

        const emitted = wrapper.emitted('update:modelValue');
        expect(emitted).toBeTruthy();
        const firstPayload = emitted?.[0]?.[0] as Record<string, unknown>;
        const secondPayload = emitted?.[1]?.[0] as Record<string, unknown>;

        expect(firstPayload.columns).toEqual(['Phase 1', 'Phase 2']);
        expect((secondPayload.rows as unknown[]).length).toBe(2);
    });
});
