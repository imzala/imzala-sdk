import { afterEach, describe, expect, it, vi } from 'vitest';
import { DemandsApi } from '../../generated/api';
import { Imzala, describeErrorCode, isKnownErrorCode } from '../index';
import type { DemandStatus } from '../index';

// API 1.18.0: demand tracking number (external_ref).

afterEach(() => {
  vi.restoreAllMocks();
});

const ok = (data: unknown, status = 200) => ({ data: { success: true, data }, status }) as any;
const client = () => new Imzala({ apiKey: 'imz_test' });
const REF = 'SIP-2026-00042';

describe('external_ref', () => {
  it('demands.create() sends external_ref from the request body', async () => {
    const spy = vi.spyOn(DemandsApi.prototype, 'apiV1DemandsPost').mockResolvedValue(ok({ id: 'd1', external_ref: REF }, 201));
    await client().demands.create({ template_id: 't1', party_mapping: [], external_ref: REF } as any);
    const args = spy.mock.calls[0][0] as any;
    expect(args.createDemandRequest.external_ref).toBe(REF);
  });

  it('demands.uploadDocument() forwards externalRef', async () => {
    const spy = vi.spyOn(DemandsApi.prototype, 'apiV1DemandsUploadPost').mockResolvedValue(ok({ id: 'd2' }, 201));
    await client().demands.uploadDocument({
      files: [{ content: Buffer.from('%PDF-1.4'), filename: 'a.pdf' }],
      parties: [{ first_name: 'Ayşe', last_name: 'Yılmaz', email: 'ayse@example.com' }],
      externalRef: REF,
    });
    expect((spy.mock.calls[0][0] as any).externalRef).toBe(REF);
  });

  it('demands.list() filters by externalRef', async () => {
    const spy = vi.spyOn(DemandsApi.prototype, 'apiV1DemandsGet').mockResolvedValue(
      ok({ demands: [{ id: 'd1', external_ref: REF }], total: 1, page: 1, limit: 20 }),
    );
    const list = await client().demands.list({ externalRef: REF });
    expect((spy.mock.calls[0][0] as any).externalRef).toBe(REF);
    expect(list.demands?.[0].external_ref).toBe(REF);
  });

  it('demands.get() carries external_ref (null when unset)', async () => {
    vi.spyOn(DemandsApi.prototype, 'apiV1DemandsIdGet').mockResolvedValue(ok({ id: 'd1', status: 'PENDING', external_ref: null }));
    const status: DemandStatus = await client().demands.get('d1');
    expect(status.external_ref).toBeNull();
  });

  it('demands.updateExternalRef() PATCHes only external_ref', async () => {
    const spy = vi.spyOn(DemandsApi.prototype, 'apiV1DemandsIdExternalRefPatch').mockResolvedValue(ok({ id: 'd1', external_ref: REF }));
    const res = await client().demands.updateExternalRef('d1', REF);
    expect(spy.mock.calls[0][0]).toEqual({ id: 'd1', apiV1DemandsIdExternalRefPatchRequest: { external_ref: REF } });
    expect(res.external_ref).toBe(REF);
  });

  it('demands.updateExternalRef(id, null) clears the value', async () => {
    const spy = vi.spyOn(DemandsApi.prototype, 'apiV1DemandsIdExternalRefPatch').mockResolvedValue(ok({ id: 'd1', external_ref: null }));
    await client().demands.updateExternalRef('d1', null);
    expect((spy.mock.calls[0][0] as any).apiV1DemandsIdExternalRefPatchRequest).toEqual({ external_ref: null });
  });

  it('demands.updateExternalRef() is a single attempt on 429 (PATCH is never auto-retried)', async () => {
    const err = Object.assign(new Error('rate'), {
      isAxiosError: true,
      response: { status: 429, data: { success: false, code: 'RATE_LIMITED' }, headers: {} },
    });
    const spy = vi.spyOn(DemandsApi.prototype, 'apiV1DemandsIdExternalRefPatch').mockRejectedValue(err);
    await expect(client().demands.updateExternalRef('d1', REF)).rejects.toBeTruthy();
    expect(spy).toHaveBeenCalledTimes(1);
  });
});

describe('new error codes', () => {
  it.each(['EXTERNAL_REF_INVALID', 'EXTERNAL_REF_TOO_LONG'])('%s is catalogued with a description', (code) => {
    expect(isKnownErrorCode(code)).toBe(true);
    expect(describeErrorCode(code)).toMatch(/Takip numarası/);
    expect(describeErrorCode(code)).not.toContain('—');
  });
});
