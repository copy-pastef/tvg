/**
 * @license
 * SPDX-License-Identifier: Apache-2.0
 */

export interface Channel {
  id: number;
  name: string;
  logo: string;
  stream_url: string;
  category: string;
  status: 'active' | 'inactive';
  created_at?: string;
}

export type Category = 'News' | 'Sports' | 'Entertainment' | 'Kids' | 'Islamic';

export interface Admin {
  id: number;
  username: string;
}

export interface Notice {
  id: number;
  title: string;
  message: string;
  type: 'info' | 'warning' | 'danger' | 'success';
  active: boolean;
  created_at: string;
}

