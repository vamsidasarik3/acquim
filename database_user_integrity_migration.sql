-- ============================================================================
-- AcquiMerge: Non-Destructive User Integrity Schema Fix
-- Preserves all existing customer records and roles.
-- ============================================================================

-- 1. Prevent profile updates from overwriting original registration timestamp
ALTER TABLE `customerlist`
  MODIFY COLUMN `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP;

-- 2. Replace invalid zero-date default on updated_at with NULL
ALTER TABLE `customerlist`
  MODIFY COLUMN `updated_at` DATETIME NULL DEFAULT NULL;

-- 3. Speed up OTP verification / resend lookups on temp_customer_signup
ALTER TABLE `temp_customer_signup`
  ADD INDEX `idx_temp_signup_email` (`email`);
