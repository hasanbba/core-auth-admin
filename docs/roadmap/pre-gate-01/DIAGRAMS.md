# Dependency and boundary diagrams

## Current dependencies

~~~mermaid
flowchart LR
 ENV01-->PRE01
 PRE01-->PRE02
 PRE01-->PRE03
 PRE02-->PRE03
 PRE03-->Approval010
 Approval010-->PSD010
 PSD010-->PSD011
 PSD010-->PSD012
 PRE02-->PSD012
 PSD011-. optional versioned baseline .->PSD012
 PSD012-->PSD013
 PRE03-->DES02
 PRE03-->DES03
 PRE03-->SEC01
~~~

## Current blockage

~~~mermaid
flowchart LR
 UnresolvedWEB01-->PendingPRE01
 PendingPRE01-->GatedPRE02
 GatedPRE02-->GatedPRE03
 GatedPRE03-->GatedPSD010
~~~

## Activity eligibility

~~~mermaid
flowchart LR
 Activity-->Applicability
 Applicability-->Evidence
 Evidence-->ExactApproval
 ExactApproval-->BoundedOperation
 BoundedOperation-->OutputReview
~~~

## Parallel tracks

~~~mermaid
flowchart LR
 VerifiedCLI-->PrivateAnalysis
 PrivateAnalysis-->CompatibilityInputs
 ApprovedSecurityWork-->ProtectionEvidence
 ProtectionEvidence-->WEBEvidence
 CompatibilityInputs-->PRE03Review
 WEBEvidence-->PRE01Review
 PRE01Review-->PRE02Acceptance
 PRE02Acceptance-->PRE03Review
~~~

## Isolation

~~~mermaid
flowchart LR
 ApprovedInputs-->PrivateAnalysis
 PrivateAnalysis-->RedactedReport
 PrivateAnalysis-->StopBoundary
 ServedRoots-->Excluded
 SharedDB-->Excluded
 PackageExecution-->Excluded
~~~

## Sensitive deployment

~~~mermaid
flowchart LR
 HarmlessProtectionEvidence-->ProtectionAcceptance
 ProtectionAcceptance-->ApprovedSensitivePlacement
 ApprovedSensitivePlacement-->ApprovedActivation
~~~

## Deferral lifecycle

~~~mermaid
flowchart LR
 DeferredIdentity-->EntryGuard
 EntryGuard-->ApprovedResumption
 ApprovedResumption-->EvidenceReview
 EvidenceReview-->CriterionReconciliation
 CriterionReconciliation-->MilestoneAcceptance
~~~

## Owner decisions

~~~mermaid
flowchart LR
 DocumentReview-->ModelDecision
 ModelDecision-->ExceptionDecision
 ExceptionDecision-->InterpretationDecision
 InterpretationDecision-->OperationDecision
~~~

## Recovery

~~~mermaid
flowchart LR
 UnexpectedState-->Stop
 Stop-->Contain
 Contain-->OwnerReview
 OwnerReview-->ScopedRecovery
 ScopedRecovery-->IntegrityEvidence
~~~

## Live convergence

~~~mermaid
flowchart LR
 AcceptedBuild-->LiveGate
 ProtectedRepository-->LiveGate
 VerifiedWebRuntime-->LiveGate
 ApprovedDBIfNeeded-->LiveGate
 ApprovalAndRecovery-->LiveGate
 LiveGate-->Availability
~~~
